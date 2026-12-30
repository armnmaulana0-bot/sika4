<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <div class="container">
        <h2 class="page-title">Data Mahasiswa</h2>
        <p class="page-subtitle">Admin dan Dosen dapat menambah serta mengedit data mahasiswa.</p>
        <?php if (!empty($flash)): ?><div class="alert-ok"><?= htmlspecialchars($flash) ?></div><?php endif; ?>
        <div class="card">
            <div class="section-header"><h3>Tambah Mahasiswa Baru</h3></div>
            <form class="form-grid" method="POST" action="index.php?page=mahasiswa">
                <input type="hidden" name="action" value="create">
                <div class="form-group"><label>NIM</label><input type="text" name="nim" required></div>
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" required></div>
                <div class="form-group"><label>Jurusan / Prodi</label><select name="prodi" required><option value="Teknik Informatika">Teknik Informatika</option><option value="Sistem Informasi">Sistem Informasi</option></select></div>
                <div class="form-group"><label>Angkatan</label><input type="number" name="angkatan" value="2026" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email"></div>
                <div class="form-group"><button type="submit" class="btn btn-primary btn-block">Simpan</button></div>
            </form>
        </div>
        <div class="card">
            <div class="section-header">
                <h3>Daftar Mahasiswa</h3>
                <input id="searchMahasiswa" type="text" placeholder="Cari NIM, nama, jurusan..." onkeyup="filterMahasiswaTable()" style="max-width:260px;">
            </div>
            <div class="table-wrap">
                <table id="tableMahasiswa">
                    <thead><tr><th>NIM</th><th>Nama</th><th>Jurusan / Prodi</th><th>Angkatan</th><th>Email</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['nim']) ?></td>
                            <td><?= htmlspecialchars($r['nama']) ?></td>
                            <td><span class="badge <?= $r['prodi'] === 'Teknik Informatika' ? 'badge-ti' : 'badge-si' ?>"><?= htmlspecialchars($r['prodi']) ?></span></td>
                            <td><?= htmlspecialchars($r['angkatan']) ?></td>
                            <td><?= htmlspecialchars($r['email'] ?? '-') ?></td>
                            <td>
                                <div class="actions-cell">
                                    <button type="button" class="btn btn-edit" data-id="<?= (int)$r['id'] ?>" data-nim="<?= htmlspecialchars($r['nim']) ?>" data-nama="<?= htmlspecialchars($r['nama']) ?>" data-prodi="<?= htmlspecialchars($r['prodi']) ?>" data-angkatan="<?= htmlspecialchars($r['angkatan']) ?>" data-email="<?= htmlspecialchars($r['email'] ?? '') ?>" onclick="openEditMahasiswaModal(this)">Edit</button>
                                    <?php if ($role === 'admin'): ?>
                                    <form method="POST" action="index.php?page=mahasiswa" onsubmit="return confirm('Hapus data mahasiswa ini?')" style="margin:0;">
                                        <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div id="editMahasiswaModal" class="modal-backdrop">
        <div class="modal-box">
            <h3>Edit Data Mahasiswa</h3>
            <form method="POST" action="index.php?page=mahasiswa">
                <input type="hidden" name="action" value="update"><input type="hidden" id="edit_id" name="id">
                <div class="form-group"><label>NIM</label><input type="text" id="edit_nim" name="nim" required></div>
                <div class="form-group"><label>Nama Lengkap</label><input type="text" id="edit_nama" name="nama" required></div>
                <div class="form-group"><label>Jurusan / Prodi</label><select id="edit_prodi" name="prodi" required><option value="Teknik Informatika">Teknik Informatika</option><option value="Sistem Informasi">Sistem Informasi</option></select></div>
                <div class="form-group"><label>Angkatan</label><input type="number" id="edit_angkatan" name="angkatan" required></div>
                <div class="form-group"><label>Email</label><input type="email" id="edit_email" name="email"></div>
                <div class="modal-actions"><button type="button" class="btn btn-secondary" onclick="closeEditMahasiswaModal()">Batal</button><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
