<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <div class="container">
        <h2 class="page-title">Selamat datang, <?= htmlspecialchars($_SESSION['user']['nama_lengkap']) ?></h2>
        <p class="page-subtitle">Login sebagai <strong><?= htmlspecialchars(ucfirst($_SESSION['user']['role'])) ?></strong></p>

        <div class="grid-stats">
            <div class="card"><div class="stat-label">Total Mahasiswa</div><div class="stat-num"><?= $stats['mahasiswa'] ?></div></div>
            <div class="card"><div class="stat-label">Total Dosen</div><div class="stat-num"><?= $stats['dosen'] ?></div></div>
            <div class="card"><div class="stat-label">Mata Kuliah</div><div class="stat-num"><?= $stats['matakuliah'] ?></div></div>
            <div class="card"><div class="stat-label">Data KRS</div><div class="stat-num"><?= $stats['krs'] ?></div></div>
        </div>

        <div class="card">
            <div class="section-header">
                <h3>Daftar Mahasiswa</h3>
                <?php if (in_array($_SESSION['user']['role'] ?? '', ['admin', 'dosen'], true)): ?>
                    <a href="index.php?page=mahasiswa" class="btn btn-primary">Kelola Data Mahasiswa</a>
                <?php endif; ?>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>NIM</th><th>Nama Lengkap</th><th>Jurusan / Prodi</th><th>Angkatan</th><th>Email</th></tr></thead>
                    <tbody>
                        <?php foreach ($mahasiswaList as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nim']) ?></td>
                            <td><?= htmlspecialchars($m['nama']) ?></td>
                            <td><span class="badge <?= $m['prodi'] === 'Teknik Informatika' ? 'badge-ti' : 'badge-si' ?>"><?= htmlspecialchars($m['prodi']) ?></span></td>
                            <td><?= htmlspecialchars($m['angkatan']) ?></td>
                            <td><?= htmlspecialchars($m['email'] ?? '-') ?></td>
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
