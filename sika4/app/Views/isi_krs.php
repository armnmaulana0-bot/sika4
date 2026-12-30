<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi KRS - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <div class="container">
        <h2 class="page-title">Isi Kartu Rencana Studi (KRS)</h2>
        <p class="page-subtitle">Pilih mata kuliah lalu klik tombol <strong>Ajukan Validasi KRS</strong> agar diperiksa oleh dosen.</p>

        <?php if (!empty($flash)): ?><div class="alert-ok"><?= htmlspecialchars($flash) ?></div><?php endif; ?>

        <?php if ($profil): ?>
        <?php
            $totalSks = 0;
            $hasDraftOrRejected = false;
            foreach ($krsList as $k) {
                $totalSks += (int) $k['sks'];
                if (in_array($k['status_validasi'], ['Draft', 'Ditolak'], true)) {
                    $hasDraftOrRejected = true;
                }
            }
        ?>
        <div class="card">
            <div class="section-header">
                <h3>Tambah Mata Kuliah ke KRS</h3>
                <span class="badge badge-si">Total SKS Diambil: <?= $totalSks ?> SKS</span>
            </div>
            <form class="form-grid" method="POST" action="index.php?page=isi_krs">
                <input type="hidden" name="action" value="add_mk">
                <div class="form-group" style="grid-column: span 2;">
                    <label>Pilih Mata Kuliah</label>
                    <select name="matakuliah_id" required>
                        <?php foreach ($mataKuliah as $mk): ?>
                            <option value="<?= (int) $mk['id'] ?>">
                                <?= htmlspecialchars($mk['kode'] . ' - ' . $mk['nama_mk'] . ' (' . $mk['sks'] . ' SKS | Sem ' . $mk['semester'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">+ Tambah ke KRS</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="section-header">
                <h3>Daftar KRS Saya</h3>
                <?php if ($hasDraftOrRejected): ?>
                <form method="POST" action="index.php?page=isi_krs" style="margin:0;">
                    <input type="hidden" name="action" value="ajukan_validasi">
                    <button type="submit" class="btn btn-success">Ajukan Validasi KRS</button>
                </form>
                <?php endif; ?>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Semester</th>
                            <th>Dosen Pengampu</th>
                            <th>Status Validasi</th>
                            <th>Catatan Dosen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($krsList)): ?>
                            <tr><td colspan="8">Belum ada mata kuliah di KRS Anda.</td></tr>
                        <?php else: ?>
                            <?php foreach ($krsList as $k): ?>
                            <?php
                                $st = $k['status_validasi'] ?? 'Draft';
                                $cls = $st === 'Disetujui' ? 'badge-approved' : ($st === 'Menunggu Validasi' ? 'badge-pending' : ($st === 'Ditolak' ? 'badge-rejected' : 'badge-draft'));
                            ?>
                            <tr>
                                <td><code><?= htmlspecialchars($k['kode']) ?></code></td>
                                <td><?= htmlspecialchars($k['nama_mk']) ?></td>
                                <td><?= (int) $k['sks'] ?></td>
                                <td><?= (int) $k['semester'] ?></td>
                                <td><?= htmlspecialchars($k['nama_dosen'] ?? '-') ?></td>
                                <td><span class="badge <?= $cls ?>"><?= htmlspecialchars($st) ?></span></td>
                                <td><?= htmlspecialchars($k['catatan_dosen'] ?? '-') ?></td>
                                <td>
                                    <?php if (in_array($st, ['Draft', 'Ditolak'], true)): ?>
                                    <form method="POST" action="index.php?page=isi_krs" onsubmit="return confirm('Hapus mata kuliah ini dari KRS?')" style="margin:0;">
                                        <input type="hidden" name="action" value="delete_mk">
                                        <input type="hidden" name="krs_id" value="<?= (int) $k['id'] ?>">
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                    <?php else: ?>
                                        <span style="font-size:12px;color:#64748b;">Terkunci</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
            <div class="card">Data mahasiswa untuk akun ini belum terhubung ke tabel mahasiswa.</div>
        <?php endif; ?>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
