<?php
require_once __DIR__ . '/../Models/MahasiswaModel.php';
require_once __DIR__ . '/../Models/DosenModel.php';
require_once __DIR__ . '/../Models/AuthUserModel.php';
require_once __DIR__ . '/../Models/KrsModel.php';
require_once __DIR__ . '/../../config/Database.php';

class DashboardController {
    private function handleFotoUpload(string $fieldName = 'foto'): ?string {
        if (empty($_FILES[$fieldName]['name']) || ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException('Format foto harus JPG, PNG, WEBP, atau GIF.');
        }
        if ($_FILES[$fieldName]['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException('Ukuran foto maksimal 2 MB.');
        }
        $uploadDir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = 'avatar_' . $_SESSION['user']['id'] . '_' . time() . '.' . $ext;
        if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $uploadDir . $filename)) {
            throw new RuntimeException('Gagal mengunggah foto profil.');
        }
        return $filename;
    }

    public function index(): void {
        $db = Database::getConnection();
        $mhsModel = new MahasiswaModel();
        $stats = [
            'mahasiswa' => (int) $db->query('SELECT COUNT(*) FROM mahasiswa')->fetchColumn(),
            'dosen' => (int) $db->query('SELECT COUNT(*) FROM dosen')->fetchColumn(),
            'matakuliah' => (int) $db->query('SELECT COUNT(*) FROM matakuliah')->fetchColumn(),
            'krs' => (int) $db->query('SELECT COUNT(*) FROM krs')->fetchColumn(),
        ];
        $mahasiswaList = $mhsModel->all();
        require __DIR__ . '/../Views/dashboard.php';
    }

    public function mahasiswa(): void {
        $model = new MahasiswaModel();
        $role = $_SESSION['user']['role'] ?? 'mahasiswa';
        if (!in_array($role, ['admin', 'dosen'], true)) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'create') {
                $model->create($_POST);
                $_SESSION['flash'] = 'Data mahasiswa berhasil ditambahkan.';
            } elseif ($action === 'update' && !empty($_POST['id'])) {
                $model->update((int) $_POST['id'], $_POST);
                $_SESSION['flash'] = 'Data mahasiswa berhasil diperbarui.';
            } elseif ($action === 'delete' && !empty($_POST['id']) && $role === 'admin') {
                $model->delete((int) $_POST['id']);
                $_SESSION['flash'] = 'Data mahasiswa berhasil dihapus.';
            }
            header('Location: index.php?page=mahasiswa');
            exit;
        }
        $rows = $model->all();
        $flash = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);
        require __DIR__ . '/../Views/mahasiswa.php';
    }

    public function dosen(): void {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit;
        }
        $model = new DosenModel();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'create') {
                $model->create($_POST);
                $_SESSION['flash'] = 'Data dosen berhasil ditambahkan.';
            } elseif ($action === 'delete' && !empty($_POST['id'])) {
                $model->delete((int) $_POST['id']);
                $_SESSION['flash'] = 'Data dosen berhasil dihapus.';
            }
            header('Location: index.php?page=dosen');
            exit;
        }
        $rows = $model->all();
        $flash = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);
        require __DIR__ . '/../Views/dosen.php';
    }

    public function tambahAkun(): void {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit;
        }
        $userModel = new AuthUserModel();
        $error = '';
        $flash = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'create';
            if ($action === 'create') {
                $username = trim($_POST['username'] ?? '');
                $password = trim($_POST['password'] ?? '');
                $nama = trim($_POST['nama_lengkap'] ?? '');
                $userRole = $_POST['role'] ?? 'mahasiswa';
                if ($username === '' || $password === '' || $nama === '') {
                    $error = 'Semua kolom wajib diisi.';
                } elseif ($userModel->findByUsername($username)) {
                    $error = 'Username sudah digunakan.';
                } else {
                    $userModel->create(['username' => $username, 'password' => $password, 'nama_lengkap' => $nama, 'role' => in_array($userRole, ['admin', 'dosen', 'mahasiswa'], true) ? $userRole : 'mahasiswa']);
                    $_SESSION['flash'] = 'Akun baru berhasil ditambahkan.';
                    header('Location: index.php?page=tambah_akun');
                    exit;
                }
            } elseif ($action === 'delete' && !empty($_POST['id'])) {
                $deleteId = (int) $_POST['id'];
                if ($deleteId !== (int) ($_SESSION['user']['id'] ?? 0)) {
                    $userModel->delete($deleteId);
                    $_SESSION['flash'] = 'Akun berhasil dihapus.';
                }
                header('Location: index.php?page=tambah_akun');
                exit;
            }
        }
        $users = $userModel->all();
        require __DIR__ . '/../Views/tambah_akun.php';
    }

    public function isiKrs(): void {
        if (($_SESSION['user']['role'] ?? '') !== 'mahasiswa') {
            header('Location: index.php?page=dashboard');
            exit;
        }
        $mhsModel = new MahasiswaModel();
        $krsModel = new KrsModel();
        $profil = $mhsModel->findByName($_SESSION['user']['nama_lengkap'] ?? '');
        $flash = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);

        if ($profil && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'add_mk' && !empty($_POST['matakuliah_id'])) {
                $krsModel->addKrs((int) $profil['id'], (int) $_POST['matakuliah_id']);
                $_SESSION['flash'] = 'Mata kuliah ditambahkan ke KRS (status: Draft).';
            } elseif ($action === 'delete_mk' && !empty($_POST['krs_id'])) {
                $krsModel->deleteKrs((int) $_POST['krs_id'], (int) $profil['id']);
                $_SESSION['flash'] = 'Mata kuliah dihapus dari KRS.';
            } elseif ($action === 'ajukan_validasi') {
                $krsModel->ajukanValidasi((int) $profil['id']);
                $_SESSION['flash'] = 'KRS berhasil diajukan untuk validasi dosen.';
            }
            header('Location: index.php?page=isi_krs');
            exit;
        }

        $mataKuliah = $krsModel->allMataKuliah();
        $krsList = $profil ? $krsModel->byMahasiswa((int) $profil['id']) : [];
        require __DIR__ . '/../Views/isi_krs.php';
    }

    public function validasiKrs(): void {
        if (!in_array($_SESSION['user']['role'] ?? '', ['dosen', 'admin'], true)) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        $krsModel = new KrsModel();
        $flash = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['krs_id'])) {
            $status = $_POST['status'] ?? '';
            $catatan = $_POST['catatan_dosen'] ?? '';
            $krsModel->updateValidasi((int) $_POST['krs_id'], $status, $catatan);
            $_SESSION['flash'] = 'Status validasi KRS diperbarui menjadi ' . $status . '.';
            header('Location: index.php?page=validasi_krs');
            exit;
        }

        $rows = $krsModel->allForValidation();
        require __DIR__ . '/../Views/validasi_krs.php';
    }

    public function profilMahasiswa(): void {
        $mhsModel = new MahasiswaModel();
        $userModel = new AuthUserModel();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        if (($_SESSION['user']['role'] ?? '') !== 'mahasiswa') {
            header('Location: index.php?page=dashboard');
            exit;
        }
        $profil = $mhsModel->findByName($_SESSION['user']['nama_lengkap'] ?? '');
        $error = '';
        $flash = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'update_profile' && $profil) {
                try {
                    $foto = $this->handleFotoUpload('foto');
                    $newNama = trim($_POST['nama'] ?? $profil['nama']);
                    $mhsModel->updateSelfProfile((int) $profil['id'], ['nama' => $newNama, 'email' => $_POST['email'] ?? '', 'no_hp' => $_POST['no_hp'] ?? '', 'alamat' => $_POST['alamat'] ?? ''], $foto);
                    $userModel->updateProfile($userId, $newNama, $foto);
                    $_SESSION['user']['nama_lengkap'] = $newNama;
                    if ($foto !== null) $_SESSION['user']['foto'] = $foto;
                    $_SESSION['flash'] = 'Profil berhasil diperbarui.';
                    header('Location: index.php?page=profil_mahasiswa');
                    exit;
                } catch (Throwable $e) {
                    $error = $e->getMessage();
                }
            } elseif ($action === 'change_password') {
                $oldPw = trim($_POST['old_password'] ?? '');
                $newPw = trim($_POST['new_password'] ?? '');
                $confirmPw = trim($_POST['confirm_password'] ?? '');
                $user = $userModel->findById($userId);
                if (!$user || ($user['password'] !== $oldPw && !password_verify($oldPw, $user['password']))) {
                    $error = 'Password lama tidak sesuai.';
                } elseif (strlen($newPw) < 6) {
                    $error = 'Password baru minimal 6 karakter.';
                } elseif ($newPw !== $confirmPw) {
                    $error = 'Konfirmasi password baru tidak cocok.';
                } else {
                    $userModel->updatePassword($userId, $newPw);
                    $_SESSION['flash'] = 'Password berhasil diubah.';
                    header('Location: index.php?page=profil_mahasiswa');
                    exit;
                }
            }
        }
        require __DIR__ . '/../Views/profil_mahasiswa.php';
    }

    public function profilDosen(): void {
        $dosenModel = new DosenModel();
        $userModel = new AuthUserModel();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        if (($_SESSION['user']['role'] ?? '') !== 'dosen') {
            header('Location: index.php?page=dashboard');
            exit;
        }
        $profil = $dosenModel->findByName($_SESSION['user']['nama_lengkap'] ?? '');
        $error = '';
        $flash = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'update_profile' && $profil) {
                try {
                    $foto = $this->handleFotoUpload('foto');
                    $newNama = trim($_POST['nama'] ?? $profil['nama']);
                    $dosenModel->updateSelfProfile((int) $profil['id'], ['nama' => $newNama, 'bidang' => $_POST['bidang'] ?? $profil['bidang'], 'email' => $_POST['email'] ?? '', 'no_hp' => $_POST['no_hp'] ?? '', 'alamat' => $_POST['alamat'] ?? ''], $foto);
                    $userModel->updateProfile($userId, $newNama, $foto);
                    $_SESSION['user']['nama_lengkap'] = $newNama;
                    if ($foto !== null) $_SESSION['user']['foto'] = $foto;
                    $_SESSION['flash'] = 'Profil berhasil diperbarui.';
                    header('Location: index.php?page=profil_dosen');
                    exit;
                } catch (Throwable $e) {
                    $error = $e->getMessage();
                }
            } elseif ($action === 'change_password') {
                $oldPw = trim($_POST['old_password'] ?? '');
                $newPw = trim($_POST['new_password'] ?? '');
                $confirmPw = trim($_POST['confirm_password'] ?? '');
                $user = $userModel->findById($userId);
                if (!$user || ($user['password'] !== $oldPw && !password_verify($oldPw, $user['password']))) {
                    $error = 'Password lama tidak sesuai.';
                } elseif (strlen($newPw) < 6) {
                    $error = 'Password baru minimal 6 karakter.';
                } elseif ($newPw !== $confirmPw) {
                    $error = 'Konfirmasi password baru tidak cocok.';
                } else {
                    $userModel->updatePassword($userId, $newPw);
                    $_SESSION['flash'] = 'Password berhasil diubah.';
                    header('Location: index.php?page=profil_dosen');
                    exit;
                }
            }
        }
        require __DIR__ . '/../Views/profil_dosen.php';
    }
}
