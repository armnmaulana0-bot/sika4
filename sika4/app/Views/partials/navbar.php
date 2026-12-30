<?php
$activePage = $_GET['page'] ?? 'dashboard';
$role = $_SESSION['user']['role'] ?? '';
?>
<nav class="navbar">
    <div class="navbar-brand">SIKA 4 &mdash; Sistem Informasi Akademik</div>
    <div class="navbar-links">
        <a href="index.php?page=dashboard" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <?php if ($role === 'admin' || $role === 'dosen'): ?>
            <a href="index.php?page=mahasiswa" class="<?= $activePage === 'mahasiswa' ? 'active' : '' ?>">Data Mahasiswa</a>
            <a href="index.php?page=validasi_krs" class="<?= $activePage === 'validasi_krs' ? 'active' : '' ?>">Validasi KRS</a>
        <?php endif; ?>
        <?php if ($role === 'admin'): ?>
            <a href="index.php?page=dosen" class="<?= $activePage === 'dosen' ? 'active' : '' ?>">Data Dosen</a>
            <a href="index.php?page=tambah_akun" class="<?= $activePage === 'tambah_akun' ? 'active' : '' ?>">Tambah Akun</a>
        <?php endif; ?>
        <?php if ($role === 'mahasiswa'): ?>
            <a href="index.php?page=isi_krs" class="<?= $activePage === 'isi_krs' ? 'active' : '' ?>">Isi KRS</a>
            <a href="index.php?page=profil_mahasiswa" class="<?= $activePage === 'profil_mahasiswa' ? 'active' : '' ?>">Profil Saya</a>
        <?php elseif ($role === 'dosen'): ?>
            <a href="index.php?page=profil_dosen" class="<?= $activePage === 'profil_dosen' ? 'active' : '' ?>">Profil Saya</a>
        <?php endif; ?>
        <a href="index.php?page=logout">Logout (<?= htmlspecialchars($_SESSION['user']['username'] ?? '') ?>)</a>
    </div>
</nav>
