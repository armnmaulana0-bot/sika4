<?php
require_once __DIR__ . '/../../config/Database.php';

class AuthUserModel {
    private PDO $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function all(): array {
        return $this->db->query('SELECT id, username, nama_lengkap, role, foto, created_at FROM users ORDER BY id DESC')->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $stmt->execute(['u' => $username]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void {
        $stmt = $this->db->prepare('INSERT INTO users (username, password, nama_lengkap, role) VALUES (:username, :password, :nama_lengkap, :role)');
        $stmt->execute([
            'username' => trim($data['username']),
            'password' => trim($data['password']),
            'nama_lengkap' => trim($data['nama_lengkap']),
            'role' => $data['role'],
        ]);
    }

    public function updateProfile(int $id, string $nama, ?string $foto = null): void {
        if ($foto !== null) {
            $stmt = $this->db->prepare('UPDATE users SET nama_lengkap = :nama, foto = :foto WHERE id = :id');
            $stmt->execute(['id' => $id, 'nama' => trim($nama), 'foto' => $foto]);
        } else {
            $stmt = $this->db->prepare('UPDATE users SET nama_lengkap = :nama WHERE id = :id');
            $stmt->execute(['id' => $id, 'nama' => trim($nama)]);
        }
    }

    public function updatePassword(int $id, string $newPassword): void {
        $stmt = $this->db->prepare('UPDATE users SET password = :pw WHERE id = :id');
        $stmt->execute(['id' => $id, 'pw' => $newPassword]);
    }

    public function delete(int $id): void {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function authenticate(string $username, string $password): ?array {
        $user = $this->findByUsername($username);
        if (!$user) return null;
        if ($user['password'] === $password || password_verify($password, $user['password'])) return $user;
        return null;
    }
}
