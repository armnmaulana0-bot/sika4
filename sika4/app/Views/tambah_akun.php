<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Akun - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <div class="container">
        <h2 class="page-title">Tambah Akun</h2>
        <?php if (!empty($error)): ?><div class="alert-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if (!empty($flash)): ?><div class="alert-ok"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
        <div class="card">
            <div class="section-header"><h3>Form Tambah Akun Baru</h3></div>
            <form class="form-grid" method="POST" action="index.php?page=tambah_akun">
                <input type="hidden" name="action" value="create">
                <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" required></div>
                <div class="form-group"><label>Role</label><select name="role" required><option value="mahasiswa">Mahasiswa</option><option value="dosen">Dosen</option><option value="admin">Admin</option></select></div>
                <div class="form-group"><button type="submit" class="btn btn-primary btn-block">Tambah Akun</button></div>
            </form>
        </div>
        <div class="card">
            <div class="section-header"><h3>Daftar Akun Terdaftar</h3></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Username</th><th>Nama Lengkap</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($u['username']) ?></code></td>
                            <td><?= htmlspecialchars($u['nama_lengkap']) ?></td>
                            <td><span class="badge <?= $u['role']==='admin'?'badge-admin':($u['role']==='dosen'?'badge-dosen':'badge-si') ?>"><?= htmlspecialchars(ucfirst($u['role'])) ?></span></td>
                            <td><?= htmlspecialchars($u['created_at'] ?? '-') ?></td>
                            <td><?php if ((int)$u['id'] !== (int)($_SESSION['user']['id'] ?? 0)): ?><form method="POST" action="index.php?page=tambah_akun" onsubmit="return confirm('Hapus akun ini?')" style="margin:0;"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button type="submit" class="btn btn-danger">Hapus</button></form><?php else: ?><span style="font-size:12px;color:#64748b;">Akun aktif</span><?php endif; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
