<?php
session_start();

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';

$page = $_GET['page'] ?? 'dashboard';
$auth = new AuthController();
$dash = new DashboardController();

if ($page === 'login') { $auth->showLogin(); exit; }
if ($page === 'do_login' && $_SERVER['REQUEST_METHOD'] === 'POST') { $auth->login(); exit; }
if ($page === 'register') { $auth->showRegister(); exit; }
if ($page === 'do_register' && $_SERVER['REQUEST_METHOD'] === 'POST') { $auth->register(); exit; }
if ($page === 'logout') { $auth->logout(); exit; }

if (empty($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

switch ($page) {
    case 'mahasiswa':
        $dash->mahasiswa();
        break;
    case 'dosen':
        $dash->dosen();
        break;
    case 'tambah_akun':
        $dash->tambahAkun();
        break;
    case 'isi_krs':
        $dash->isiKrs();
        break;
    case 'validasi_krs':
        $dash->validasiKrs();
        break;
    case 'profil_mahasiswa':
        $dash->profilMahasiswa();
        break;
    case 'profil_dosen':
        $dash->profilDosen();
        break;
    case 'dashboard':
    default:
        $dash->index();
        break;
}
