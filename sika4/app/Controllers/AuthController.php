<?php
require_once __DIR__ . '/../Models/AuthUserModel.php';

class AuthController {
    public function showLogin(string $error = '', string $success = ''): void {
        require __DIR__ . '/../Views/login.php';
    }

    public function showRegister(string $error = ''): void {
        require __DIR__ . '/../Views/register.php';
    }

    public function login(): void {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $model = new AuthUserModel();
        $user = $model->authenticate($username, $password);

        if ($user) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role' => $user['role'],
                'foto' => $user['foto'] ?? null,
            ];
            header('Location: index.php?page=dashboard');
            exit;
        }
        $this->showLogin('Username atau password salah.');
    }

    public function register(): void {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $nama = trim($_POST['nama_lengkap'] ?? '');
        $role = $_POST['role'] ?? 'mahasiswa';

        if ($username === '' || $password === '' || $nama === '') {
            $this->showRegister('Semua kolom wajib diisi.');
            return;
        }
        if (!in_array($role, ['mahasiswa', 'dosen'], true)) $role = 'mahasiswa';

        $model = new AuthUserModel();
        if ($model->findByUsername($username)) {
            $this->showRegister('Username sudah digunakan, silakan pilih username lain.');
            return;
        }
        $model->create(['username' => $username, 'password' => $password, 'nama_lengkap' => $nama, 'role' => $role]);
        $this->showLogin('', 'Pendaftaran akun berhasil! Silakan login.');
    }

    public function logout(): void {
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}
