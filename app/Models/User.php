<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Mencari pengguna berdasarkan username atau email.
    public function findByLogin(string $login): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM users
            WHERE username = :username OR email = :email
            LIMIT 1
        ");

        $stmt->execute([
            'username' => $login,
            'email' => $login
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Mengambil pengguna berdasarkan ID.
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, nama, username, email, role, created_at
            FROM users
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Membuat pengguna baru.
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO users
                (nama, username, email, password, role)
            VALUES
                (:nama, :username, :email, :password, :role)
        ");

        return $stmt->execute([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role']
        ]);
    }

    // Mengambil seluruh pengguna dengan pencarian dan pagination.
    public function getAll(
        string $search = '',
        string $role = '',
        int $limit = 10,
        int $offset = 0
    ): array {
        $sql = "
            SELECT id, nama, username, email, role, created_at
            FROM users
            WHERE 1=1
        ";

        $params = [];

        if ($search !== '') {
            $sql .= "
                AND (
                    nama LIKE :search_nama
                    OR username LIKE :search_username
                    OR email LIKE :search_email
                )
            ";

            $keyword = '%' . $search . '%';
            $params['search_nama'] = $keyword;
            $params['search_username'] = $keyword;
            $params['search_email'] = $keyword;
        }

        if ($role !== '' && in_array($role, ['admin', 'user'], true)) {
            $sql .= " AND role = :role";
            $params['role'] = $role;
        }

        $sql .= "
            ORDER BY created_at DESC, id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menghitung jumlah pengguna berdasarkan pencarian dan role.
    public function countAll(string $search = '', string $role = ''): int
    {
        $sql = "SELECT COUNT(*) FROM users WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= "
                AND (
                    nama LIKE :search_nama
                    OR username LIKE :search_username
                    OR email LIKE :search_email
                )
            ";

            $keyword = '%' . $search . '%';
            $params['search_nama'] = $keyword;
            $params['search_username'] = $keyword;
            $params['search_email'] = $keyword;
        }

        if ($role !== '' && in_array($role, ['admin', 'user'], true)) {
            $sql .= " AND role = :role";
            $params['role'] = $role;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    // Memeriksa username atau email sudah digunakan.
    public function exists(
        string $username,
        string $email,
        ?int $excludeId = null
    ): bool {
        $sql = "
            SELECT COUNT(*)
            FROM users
            WHERE (username = :username OR email = :email)
        ";

        $params = [
            'username' => $username,
            'email' => $email
        ];

        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Memperbarui informasi pengguna.
    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE users
            SET
                nama = :nama,
                username = :username,
                email = :email,
                role = :role
        ";

        $params = [
            'id' => $id,
            'nama' => $data['nama'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role']
        ];

        if (!empty($data['password'])) {
            $sql .= ", password = :password";

            $params['password'] = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    // Menghapus pengguna.
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM users
            WHERE id = :id
        ");

        return $stmt->execute(['id' => $id]);
    }

    // Statistik jumlah pengguna berdasarkan role.
    public function countByRole(string $role): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM users
            WHERE role = :role
        ");

        $stmt->execute(['role' => $role]);

        return (int) $stmt->fetchColumn();
    }
}
