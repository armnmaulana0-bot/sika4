<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi KRS - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <div class="container">
        <h2 class="page-title">Validasi KRS Mahasiswa</h2>
        <p class="page-subtitle">Setujui atau tolak pengajuan KRS mahasiswa.</p>

        <?php if (!empty($flash)): ?><div class="alert-ok"><?= htmlspecialchars($flash) ?></div><?php endif; ?>

        <div class="card">
            <div class="section-header"><h3>Daftar Pengajuan KRS</h3></div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Mahasiswa</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Status</th>
                            <th>Aksi Validasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr><td colspan="6">Belum ada data KRS mahasiswa.</td></tr>
                        <?php else: ?>
                            <?php foreach ($rows as $r): ?>
                            <?php
                                $st = $r['status_validasi'] ?? 'Draft';
                                $cls = $st === 'Disetujui' ? 'badge-approved' : ($st === 'Menunggu Validasi' ? 'badge-pending' : ($st === 'Ditolak' ? 'badge-rejected' : 'badge-draft'));
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($r['nim']) ?></td>
                                <td><?= htmlspecialchars($r['nama_mhs']) ?><br><small style="color:#64748b;"><?= htmlspecialchars($r['prodi']) ?></small></td>
                                <td><code><?= htmlspecialchars($r['kode']) ?></code> <?= htmlspecialchars($r['nama_mk']) ?></td>
                                <td><?= (int) $r['sks'] ?></td>
                                <td><span class="badge <?= $cls ?>"><?= htmlspecialchars($st) ?></span><?php if (!empty($r['catatan_dosen'])): ?><br><small style="color:#64748b;"><?= htmlspecialchars($r['catatan_dosen']) ?></small><?php endif; ?></td>
                                <td>
                                    <form method="POST" action="index.php?page=validasi_krs" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin:0;">
                                        <input type="hidden" name="krs_id" value="<?= (int) $r['id'] ?>">
                                        <input type="text" name="catatan_dosen" placeholder="Catatan (opsional)" value="<?= htmlspecialchars($r['catatan_dosen'] ?? '') ?>" style="width:150px;padding:6px 8px;font-size:12px;">
                                        <button type="submit" name="status" value="Disetujui" class="btn btn-success" style="padding:6px 10px;font-size:12px;">Setujui</button>
                                        <button type="submit" name="status" value="Ditolak" class="btn btn-danger">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
