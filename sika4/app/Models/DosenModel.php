<?php
require_once __DIR__ . '/../../config/Database.php';

class DosenModel {
    private PDO $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function all(): array {
        return $this->db->query('SELECT * FROM dosen ORDER BY id ASC')->fetchAll();
    }

    public function findByName(string $nama): ?array {
        $stmt = $this->db->prepare('SELECT * FROM dosen WHERE nama = :nama LIMIT 1');
        $stmt->execute(['nama' => $nama]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void {
        $stmt = $this->db->prepare('INSERT INTO dosen (nidn, nama, bidang, email) VALUES (:nidn, :nama, :bidang, :email)');
        $stmt->execute(['nidn' => trim($data['nidn']), 'nama' => trim($data['nama']), 'bidang' => trim($data['bidang']), 'email' => trim($data['email'] ?? '') ?: null]);
    }

    public function updateSelfProfile(int $id, array $data, ?string $foto = null): void {
        if ($foto !== null) {
            $stmt = $this->db->prepare('UPDATE dosen SET nama = :nama, bidang = :bidang, email = :email, no_hp = :no_hp, alamat = :alamat, foto = :foto WHERE id = :id');
            $stmt->execute(['id' => $id, 'nama' => trim($data['nama']), 'bidang' => trim($data['bidang']), 'email' => trim($data['email'] ?? '') ?: null, 'no_hp' => trim($data['no_hp'] ?? '') ?: null, 'alamat' => trim($data['alamat'] ?? '') ?: null, 'foto' => $foto]);
        } else {
            $stmt = $this->db->prepare('UPDATE dosen SET nama = :nama, bidang = :bidang, email = :email, no_hp = :no_hp, alamat = :alamat WHERE id = :id');
            $stmt->execute(['id' => $id, 'nama' => trim($data['nama']), 'bidang' => trim($data['bidang']), 'email' => trim($data['email'] ?? '') ?: null, 'no_hp' => trim($data['no_hp'] ?? '') ?: null, 'alamat' => trim($data['alamat'] ?? '') ?: null]);
        }
    }

    public function delete(int $id): void {
        $stmt = $this->db->prepare('DELETE FROM dosen WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
