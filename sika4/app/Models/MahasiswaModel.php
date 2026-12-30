<?php
require_once __DIR__ . '/../../config/Database.php';

class MahasiswaModel {
    private PDO $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function all(): array {
        return $this->db->query('SELECT * FROM mahasiswa ORDER BY id DESC')->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM mahasiswa WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByName(string $nama): ?array {
        $stmt = $this->db->prepare('SELECT * FROM mahasiswa WHERE nama = :nama LIMIT 1');
        $stmt->execute(['nama' => $nama]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void {
        $stmt = $this->db->prepare('INSERT INTO mahasiswa (nim, nama, prodi, angkatan, email) VALUES (:nim, :nama, :prodi, :angkatan, :email)');
        $stmt->execute([
            'nim' => trim($data['nim']),
            'nama' => trim($data['nama']),
            'prodi' => $data['prodi'],
            'angkatan' => (int) $data['angkatan'],
            'email' => trim($data['email'] ?? '') ?: null,
        ]);
    }

    public function update(int $id, array $data): void {
        $stmt = $this->db->prepare('UPDATE mahasiswa SET nim = :nim, nama = :nama, prodi = :prodi, angkatan = :angkatan, email = :email WHERE id = :id');
        $stmt->execute([
            'id' => $id,
            'nim' => trim($data['nim']),
            'nama' => trim($data['nama']),
            'prodi' => $data['prodi'],
            'angkatan' => (int) $data['angkatan'],
            'email' => trim($data['email'] ?? '') ?: null,
        ]);
    }

    public function updateSelfProfile(int $id, array $data, ?string $foto = null): void {
        if ($foto !== null) {
            $stmt = $this->db->prepare('UPDATE mahasiswa SET nama = :nama, email = :email, no_hp = :no_hp, alamat = :alamat, foto = :foto WHERE id = :id');
            $stmt->execute(['id' => $id, 'nama' => trim($data['nama']), 'email' => trim($data['email'] ?? '') ?: null, 'no_hp' => trim($data['no_hp'] ?? '') ?: null, 'alamat' => trim($data['alamat'] ?? '') ?: null, 'foto' => $foto]);
        } else {
            $stmt = $this->db->prepare('UPDATE mahasiswa SET nama = :nama, email = :email, no_hp = :no_hp, alamat = :alamat WHERE id = :id');
            $stmt->execute(['id' => $id, 'nama' => trim($data['nama']), 'email' => trim($data['email'] ?? '') ?: null, 'no_hp' => trim($data['no_hp'] ?? '') ?: null, 'alamat' => trim($data['alamat'] ?? '') ?: null]);
        }
    }

    public function delete(int $id): void {
        $stmt = $this->db->prepare('DELETE FROM mahasiswa WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
