<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Buku;
use Throwable;

class BukuController
{
    private Buku $buku;
    private string $baseUrl = '/projek-mrkadafi/projek/ebook-it';

    private string $uploadDirectory;
    private string $uploadPath = 'uploads/covers/';

    public function __construct()
    {
        $this->buku = new Buku();
        $this->uploadDirectory = dirname(__DIR__, 2)
            . '/uploads/covers/';
    }

    /**
     * Memastikan administrator sudah login.
     */
    private function authorize(): void
    {
        Auth::requireAdmin();
    }

    /**
     * Mengirim respons JSON.
     */
    private function json(
        bool $success,
        string $message,
        int $status = 200,
        array $extra = []
    ): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            array_merge([
                'success' => $success,
                'message' => $message
            ], $extra),
            JSON_UNESCAPED_UNICODE
        );

        exit;
    }

    /**
     * Memeriksa token CSRF.
     */
    private function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            $this->json(
                false,
                'Sesi keamanan tidak valid. Silakan muat ulang halaman.',
                419
            );
        }
    }

    /**
     * Mengambil dan membersihkan input teks.
     */
    private function input(string $key): string
    {
        return trim((string) ($_POST[$key] ?? ''));
    }

    /**
     * Memvalidasi input buku.
     */
    private function validateInput(): array
    {
        $isbn = $this->input('isbn');

        if ($isbn === '') {
            $this->json(
                false,
                'ISBN wajib diisi. Gunakan tanda - jika ISBN tidak tersedia.'
            );
        }

        $data = [
            'isbn' => $isbn === '-' ? null : $isbn,
            'judul' => $this->input('judul'),
            'kategori' => $this->input('kategori'),
            'pengarang' => $this->input('pengarang'),
            'penerbit' => $this->input('penerbit'),
            'ukuran_halaman' => $this->input('ukuran_halaman'),
            'edisi_cetakan' => $this->input('edisi_cetakan'),
            'tahun_terbit' => $this->input('tahun_terbit'),
            'link_drive' => $this->input('link_drive')
        ];

        foreach ($data as $value) {
            if ($value === '') {
                $this->json(
                    false,
                    'Semua kolom wajib diisi.'
                );
            }
        }

        $maxLengths = [
            'isbn' => 30,
            'judul' => 255,
            'kategori' => 100,
            'pengarang' => 150,
            'penerbit' => 150,
            'ukuran_halaman' => 100,
            'edisi_cetakan' => 100
        ];

        foreach ($maxLengths as $field => $maxLength) {
            if (
                $data[$field] !== null &&
                mb_strlen($data[$field]) > $maxLength
            ) {
                $this->json(
                    false,
                    "Kolom {$field} maksimal {$maxLength} karakter."
                );
            }
        }

        if (
            !ctype_digit($data['tahun_terbit']) ||
            (int) $data['tahun_terbit'] < 1901 ||
            (int) $data['tahun_terbit'] > 2155
        ) {
            $this->json(
                false,
                'Tahun terbit tidak valid.'
            );
        }

        if (!filter_var($data['link_drive'], FILTER_VALIDATE_URL)) {
            $this->json(
                false,
                'Link Google Drive tidak valid.'
            );
        }

        $host = strtolower(
            (string) parse_url($data['link_drive'], PHP_URL_HOST)
        );

        $allowedHosts = [
            'drive.google.com',
            'docs.google.com'
        ];

        if (!in_array($host, $allowedHosts, true)) {
            $this->json(
                false,
                'Gunakan link dari Google Drive atau Google Docs.'
            );
        }

        return $data;
    }

    /**
     * Upload cover buku.
     */
    private function uploadCover(): ?string
    {
        if (
            !isset($_FILES['cover']) ||
            $_FILES['cover']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $file = $_FILES['cover'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->json(
                false,
                'Terjadi kesalahan saat mengunggah cover.'
            );
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            $this->json(
                false,
                'Ukuran cover maksimal 2 MB.'
            );
        }

        if (!is_dir($this->uploadDirectory)) {
            if (!mkdir($this->uploadDirectory, 0755, true)) {
                $this->json(
                    false,
                    'Folder penyimpanan cover tidak dapat dibuat.',
                    500
                );
            }
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mime])) {
            $this->json(
                false,
                'Format cover harus JPG, PNG, atau WEBP.'
            );
        }

        if (getimagesize($file['tmp_name']) === false) {
            $this->json(
                false,
                'File yang diunggah bukan gambar yang valid.'
            );
        }

        $filename = bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mime];

        $destination = $this->uploadDirectory . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->json(
                false,
                'Gagal menyimpan cover buku.',
                500
            );
        }

        return $this->uploadPath . $filename;
    }

    /**
     * Menghapus file cover lama.
     */
    private function removeCover(?string $cover): void
    {
        if (!$cover) {
            return;
        }

        $filename = basename($cover);

        if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)) {
            return;
        }

        $path = $this->uploadDirectory . $filename;

        if (is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Menampilkan daftar buku.
     */
    public function index(): void
    {
        $this->authorize();

        $search = is_string($_GET['search'] ?? null)
            ? trim($_GET['search'])
            : '';
        $kategori = is_string($_GET['kategori'] ?? null)
            ? trim($_GET['kategori'])
            : '';

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $totalData = $this->buku->countAll(
            $search,
            $kategori
        );

        $totalPages = max(
            1,
            (int) ceil($totalData / $limit)
        );

        $page = min($page, $totalPages);
        $offset = ($page - 1) * $limit;

        $books = $this->buku->getAll(
            $search,
            $kategori,
            $limit,
            $offset
        );

        $categories = $this->buku->getCategories();

        $csrfToken = $_SESSION['csrf_token'] ?? '';

        require dirname(__DIR__, 2)
            . '/modules/buku/index.php';
    }

    /**
     * Menampilkan form tambah buku.
     */
    public function create(): void
    {
        $this->authorize();

        $categories = $this->buku->getCategories();
        $csrfToken = $_SESSION['csrf_token'] ?? '';

        require dirname(__DIR__, 2)
            . '/modules/buku/create.php';
    }

    /**
     * Menyimpan buku baru.
     */
    public function store(): void
    {
        $this->authorize();
        $this->verifyCsrf();

        $data = $this->validateInput();

        if ($this->buku->isbnExists($data['isbn'])) {
            $this->json(
                false,
                'ISBN sudah terdaftar. Gunakan ISBN lain.'
            );
        }

        $cover = null;

        try {
            $cover = $this->uploadCover();

            $data['cover'] = $cover;

            $this->buku->create($data);

            $this->json(
                true,
                'Buku berhasil ditambahkan.',
                201
            );
        } catch (Throwable $e) {
            if ($cover !== null) {
                $this->removeCover($cover);
            }

            error_log($e->getMessage());

            $this->json(
                false,
                'Terjadi kesalahan saat menyimpan buku.',
                500
            );
        }
    }

    /**
     * Menampilkan form edit buku.
     */
    public function edit(): void
    {
        $this->authorize();

        $id = (int) ($_GET['id'] ?? 0);

        if ($id < 1) {
            http_response_code(400);
            exit('ID buku tidak valid.');
        }

        $book = $this->buku->findById($id);

        if (!$book) {
            http_response_code(404);
            exit('Buku tidak ditemukan.');
        }

        $categories = $this->buku->getCategories();
        $csrfToken = $_SESSION['csrf_token'] ?? '';

        require dirname(__DIR__, 2)
            . '/modules/buku/edit.php';
    }

    /**
     * Memperbarui buku.
     */
    public function update(): void
    {
        $this->authorize();
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id < 1) {
            $this->json(false, 'ID buku tidak valid.');
        }

        $book = $this->buku->findById($id);

        if (!$book) {
            $this->json(false, 'Buku tidak ditemukan.', 404);
        }

        $data = $this->validateInput();

        if ($this->buku->isbnExists($data['isbn'], $id)) {
            $this->json(
                false,
                'ISBN sudah digunakan oleh buku lain.'
            );
        }

        $newCover = null;

        try {
            $newCover = $this->uploadCover();

            $data['cover'] = $newCover ?? $book['cover'];

            $this->buku->update($id, $data);

            if ($newCover !== null && $book['cover']) {
                $this->removeCover($book['cover']);
            }

            $this->json(
                true,
                'Data buku berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            if ($newCover !== null) {
                $this->removeCover($newCover);
            }

            error_log($e->getMessage());

            $this->json(
                false,
                'Terjadi kesalahan saat memperbarui buku.',
                500
            );
        }
    }

    /**
     * Menghapus buku.
     */
    public function destroy(): void
    {
        $this->authorize();
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id < 1) {
            $this->json(false, 'ID buku tidak valid.');
        }

        $book = $this->buku->findById($id);

        if (!$book) {
            $this->json(
                false,
                'Buku tidak ditemukan.',
                404
            );
        }

        try {
            $this->buku->delete($id);

            $this->removeCover($book['cover']);

            $this->json(
                true,
                'Buku berhasil dihapus.'
            );
        } catch (Throwable $e) {
            error_log($e->getMessage());

            $this->json(
                false,
                'Gagal menghapus buku.',
                500
            );
        }
    }
}
