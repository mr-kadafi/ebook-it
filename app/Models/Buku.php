<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Buku
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }


    /**
     * Mengambil seluruh buku dengan pencarian,
     * filter kategori, dan pagination.
     */
    public function getAll(
        string $search = '',
        string $kategori = '',
        int $limit = 10,
        int $offset = 0
    ): array {
        $sql = "SELECT * FROM buku WHERE 1=1";
        $params = [];

        // Pencarian pada seluruh data buku yang relevan.
        if ($search !== '') {
            $sql .= " AND (
            judul LIKE :search_judul
            OR pengarang LIKE :search_pengarang
            OR penerbit LIKE :search_penerbit
            OR isbn LIKE :search_isbn
            OR kategori LIKE :search_kategori
            OR CAST(tahun_terbit AS CHAR) LIKE :search_tahun
        )";

            $keyword = "%{$search}%";

            $params['search_judul'] = $keyword;
            $params['search_pengarang'] = $keyword;
            $params['search_penerbit'] = $keyword;
            $params['search_isbn'] = $keyword;
            $params['search_kategori'] = $keyword;
            $params['search_tahun'] = $keyword;
        }

        // Filter berdasarkan kategori.
        if ($kategori !== '') {
            $sql .= " AND kategori = :kategori";
            $params['kategori'] = $kategori;
        }

        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }



    /**
     * Menghitung jumlah buku berdasarkan pencarian dan filter.
     */
    public function countAll(
        string $search = '',
        string $kategori = ''
    ): int {
        $sql = "SELECT COUNT(*) FROM buku WHERE 1=1";
        $params = [];

        // Pencarian pada seluruh data buku yang relevan.
        if ($search !== '') {
            $sql .= " AND (
            judul LIKE :search_judul
            OR pengarang LIKE :search_pengarang
            OR penerbit LIKE :search_penerbit
            OR isbn LIKE :search_isbn
            OR kategori LIKE :search_kategori
            OR CAST(tahun_terbit AS CHAR) LIKE :search_tahun
        )";

            $keyword = "%{$search}%";

            $params['search_judul'] = $keyword;
            $params['search_pengarang'] = $keyword;
            $params['search_penerbit'] = $keyword;
            $params['search_isbn'] = $keyword;
            $params['search_kategori'] = $keyword;
            $params['search_tahun'] = $keyword;
        }

        // Filter berdasarkan kategori.
        if ($kategori !== '') {
            $sql .= " AND kategori = :kategori";
            $params['kategori'] = $kategori;
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }

        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }


    /**
     * Mengambil detail buku berdasarkan ID.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM buku WHERE id = :id LIMIT 1"
        );

        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch();

        return $result ?: null;
    }

    /**
     * Mengambil seluruh kategori yang digunakan.
     */
    public function getCategories(): array
    {
        $stmt = $this->db->query(
            "SELECT DISTINCT kategori
             FROM buku
             WHERE kategori IS NOT NULL
             AND kategori <> ''
             ORDER BY kategori ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Menghitung kategori buku yang terisi.
     */
    public function countCategories(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(DISTINCT kategori)
             FROM buku
             WHERE kategori IS NOT NULL
             AND kategori <> ''"
        );

        return (int) $stmt->fetchColumn();
    }

    /**
     * Menambahkan buku baru.
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO buku (
            isbn,
            judul,
            kategori,
            pengarang,
            penerbit,
            ukuran_halaman,
            edisi_cetakan,
            tahun_terbit,
            cover,
            link_drive
        ) VALUES (
            :isbn,
            :judul,
            :kategori,
            :pengarang,
            :penerbit,
            :ukuran_halaman,
            :edisi_cetakan,
            :tahun_terbit,
            :cover,
            :link_drive
        )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    /**
     * Memperbarui data buku.
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE buku SET
            isbn = :isbn,
            judul = :judul,
            kategori = :kategori,
            pengarang = :pengarang,
            penerbit = :penerbit,
            ukuran_halaman = :ukuran_halaman,
            edisi_cetakan = :edisi_cetakan,
            tahun_terbit = :tahun_terbit,
            cover = :cover,
            link_drive = :link_drive
            WHERE id = :id";

        $data['id'] = $id;

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    /**
     * Menghapus buku.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM buku WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }

    /**
     * Memeriksa ISBN yang sudah digunakan.
     */
    public function isbnExists(
        ?string $isbn,
        ?int $excludeId = null
    ): bool {
        if ($isbn === null || trim($isbn) === '' || trim($isbn) === '-') {
            return false;
        }

        $sql = "SELECT COUNT(*) FROM buku WHERE isbn = :isbn";
        $params = ['isbn' => $isbn];

        if ($excludeId !== null) {
            $sql .= " AND id <> :id";
            $params['id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }
}
