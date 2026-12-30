<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-card">
        <h2>Daftar Akun</h2>
        <div class="login-subtitle">Buat akun baru SIKA 4</div>
        <?php if (!empty($error)): ?><div class="alert-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="index.php?page=do_register">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" required placeholder="Masukkan nama lengkap"></div>
            <div class="form-group"><label>Username</label><input type="text" name="username" required placeholder="Pilih username"></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required placeholder="Buat password"></div>
            <div class="form-group"><label>Daftar Sebagai</label><select name="role" required><option value="mahasiswa">Mahasiswa</option><option value="dosen">Dosen</option></select></div>
            <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
        </form>
        <div class="auth-switch">Sudah punya akun? <a href="index.php?page=login">Kembali ke Login</a></div>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
