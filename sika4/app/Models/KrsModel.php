<?php
require_once __DIR__ . '/../../config/Database.php';

class KrsModel {
    private PDO $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function allMataKuliah(): array {
        $sql = 'SELECT mk.*, d.nama AS nama_dosen FROM matakuliah mk LEFT JOIN dosen d ON d.id = mk.dosen_id ORDER BY mk.kode ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function byMahasiswa(int $mahasiswaId): array {
        $sql = 'SELECT k.*, mk.kode, mk.nama_mk, mk.sks, mk.semester, d.nama AS nama_dosen
                FROM krs k
                JOIN matakuliah mk ON mk.id = k.matakuliah_id
                LEFT JOIN dosen d ON d.id = mk.dosen_id
                WHERE k.mahasiswa_id = :mid
                ORDER BY k.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['mid' => $mahasiswaId]);
        return $stmt->fetchAll();
    }

    public function allForValidation(): array {
        $sql = 'SELECT k.*, m.nim, m.nama AS nama_mhs, m.prodi, mk.kode, mk.nama_mk, mk.sks
                FROM krs k
                JOIN mahasiswa m ON m.id = k.mahasiswa_id
                JOIN matakuliah mk ON mk.id = k.matakuliah_id
                ORDER BY FIELD(k.status_validasi, "Menunggu Validasi", "Draft", "Disetujui", "Ditolak"), k.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function addKrs(int $mahasiswaId, int $matakuliahId, string $tahunAjaran = '2026/2027 Ganjil'): void {
        $check = $this->db->prepare('SELECT id FROM krs WHERE mahasiswa_id = :mid AND matakuliah_id = :mkid LIMIT 1');
        $check->execute(['mid' => $mahasiswaId, 'mkid' => $matakuliahId]);
        if ($check->fetch()) {
            return;
        }
        $stmt = $this->db->prepare('INSERT INTO krs (mahasiswa_id, matakuliah_id, tahun_ajaran, status_validasi) VALUES (:mid, :mkid, :ta, "Draft")');
        $stmt->execute(['mid' => $mahasiswaId, 'mkid' => $matakuliahId, 'ta' => $tahunAjaran]);
    }

    public function deleteKrs(int $krsId, int $mahasiswaId): void {
        $stmt = $this->db->prepare('DELETE FROM krs WHERE id = :id AND mahasiswa_id = :mid AND status_validasi IN ("Draft", "Ditolak")');
        $stmt->execute(['id' => $krsId, 'mid' => $mahasiswaId]);
    }

    public function ajukanValidasi(int $mahasiswaId): void {
        $stmt = $this->db->prepare('UPDATE krs SET status_validasi = "Menunggu Validasi" WHERE mahasiswa_id = :mid AND status_validasi IN ("Draft", "Ditolak")');
        $stmt->execute(['mid' => $mahasiswaId]);
    }

    public function updateValidasi(int $krsId, string $status, string $catatan = ''): void {
        if (!in_array($status, ['Disetujui', 'Ditolak'], true)) return;
        $stmt = $this->db->prepare('UPDATE krs SET status_validasi = :st, catatan_dosen = :ct WHERE id = :id');
        $stmt->execute(['id' => $krsId, 'st' => $status, 'ct' => trim($catatan) ?: null]);
    }
}
