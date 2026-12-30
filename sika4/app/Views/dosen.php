<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <div class="container">
        <h2 class="page-title">Data Dosen</h2>
        <?php if (!empty($flash)): ?><div class="alert-ok"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
        <div class="card">
            <div class="section-header"><h3>Tambah Dosen Baru</h3></div>
            <form class="form-grid" method="POST" action="index.php?page=dosen">
                <input type="hidden" name="action" value="create">
                <div class="form-group"><label>NIDN</label><input type="text" name="nidn" required></div>
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" required></div>
                <div class="form-group"><label>Bidang Keahlian</label><input type="text" name="bidang" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email"></div>
                <div class="form-group"><button type="submit" class="btn btn-primary btn-block">Simpan</button></div>
            </form>
        </div>
        <div class="card">
            <div class="section-header"><h3>Daftar Dosen</h3></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>NIDN</th><th>Nama Dosen</th><th>Bidang</th><th>Email</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($rows as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['nidn']) ?></td>
                            <td><?= htmlspecialchars($d['nama']) ?></td>
                            <td><?= htmlspecialchars($d['bidang']) ?></td>
                            <td><?= htmlspecialchars($d['email'] ?? '-') ?></td>
                            <td><form method="POST" action="index.php?page=dosen" onsubmit="return confirm('Hapus dosen ini?')" style="margin:0;"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>"><button type="submit" class="btn btn-danger">Hapus</button></form></td>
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
