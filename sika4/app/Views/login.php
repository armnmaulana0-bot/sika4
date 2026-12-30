<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-card">
        <h2>SIKA 4</h2>
        <div class="login-subtitle">Sistem Informasi Akademik</div>
        <?php if (!empty($error)): ?><div class="alert-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if (!empty($success)): ?><div class="alert-ok"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <form method="POST" action="index.php?page=do_login">
            <div class="form-group"><label for="username">Username</label><input id="username" type="text" name="username" required placeholder="admin / dosen1 / mhs1"></div>
            <div class="form-group"><label for="password">Password</label><input id="password" type="password" name="password" required placeholder="Masukkan password"></div>
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
        <div class="auth-switch">Belum punya akun? <a href="index.php?page=register">Daftar Akun</a></div>
        <div class="hint-box"><strong>Akun Demo:</strong><br>Admin: <code>admin</code> / <code>admin123</code><br>Dosen: <code>dosen1</code> / <code>dosen123</code><br>Mahasiswa: <code>mhs1</code> / <code>mhs123</code></div>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
