<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SIKA 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <div class="container">
        <div class="section-header">
            <h2 class="page-title" style="margin:0;">Profil Saya</h2>
            <a href="index.php?page=dashboard" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>

        <?php if (!empty($error)): ?><div class="alert-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if (!empty($flash)): ?><div class="alert-ok"><?= htmlspecialchars($flash) ?></div><?php endif; ?>

        <?php if ($profil): ?>
        <div class="card">
            <div class="profile-header">
                <div class="profile-identity">
                    <div class="avatar">
                        <?php if (!empty($profil['foto']) && file_exists(__DIR__ . '/../../public/uploads/' . $profil['foto'])): ?>
                            <img src="uploads/<?= htmlspecialchars($profil['foto']) ?>" alt="Foto Profil">
                        <?php else: ?>
                            <?= htmlspecialchars(strtoupper(substr($profil['nama'], 0, 1))) ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 style="margin:0 0 4px;"><?= htmlspecialchars($profil['nama']) ?></h3>
                        <span class="badge <?= $profil['prodi'] === 'Teknik Informatika' ? 'badge-ti' : 'badge-si' ?>">
                            <?= htmlspecialchars($profil['prodi']) ?>
                        </span>
                    </div>
                </div>
                <div class="profile-btn-group">
                    <button type="button" class="btn btn-primary" onclick="openModal('editProfilModal')">Edit Profil &amp; Foto</button>
                    <button type="button" class="btn btn-edit" style="padding:9px 15px;font-size:13px;" onclick="openModal('gantiPasswordModal')">Ganti Kata Sandi</button>
                </div>
            </div>
            <div class="profile-grid">
                <div class="profile-item"><div class="label">NIM</div><div class="value"><?= htmlspecialchars($profil['nim']) ?></div></div>
                <div class="profile-item"><div class="label">Jurusan / Program Studi</div><div class="value"><?= htmlspecialchars($profil['prodi']) ?></div></div>
                <div class="profile-item"><div class="label">Angkatan</div><div class="value"><?= htmlspecialchars($profil['angkatan']) ?></div></div>
                <div class="profile-item"><div class="label">Email</div><div class="value"><?= htmlspecialchars($profil['email'] ?? '-') ?></div></div>
                <div class="profile-item"><div class="label">No. HP</div><div class="value"><?= htmlspecialchars($profil['no_hp'] ?? '-') ?></div></div>
                <div class="profile-item"><div class="label">Alamat</div><div class="value"><?= htmlspecialchars($profil['alamat'] ?? '-') ?></div></div>
            </div>
        </div>

        <!-- Daftar Mata Kuliah yang Diambil -->
        <div class="card">
            <div class="section-header">
                <h3>Mata Kuliah yang Diambil</h3>
                <a href="index.php?page=isi_krs" class="btn btn-primary">Kelola / Isi KRS</a>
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
                            <th>Status KRS</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($krsList)): ?>
                            <tr><td colspan="7">Belum ada mata kuliah yang diambil.</td></tr>
                        <?php else: ?>
                            <?php $totalSks = 0; ?>
                            <?php foreach ($krsList as $k): ?>
                            <?php
                                $totalSks += (int) $k['sks'];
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
                                <td><strong><?= htmlspecialchars($k['nilai_huruf'] ?? '-') ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="2" style="text-align:right;"><strong>Total SKS</strong></td>
                                <td colspan="5"><strong><?= $totalSks ?> SKS</strong></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Edit Profil & Foto -->
        <div id="editProfilModal" class="modal-backdrop">
            <div class="modal-box">
                <h3>Edit Profil &amp; Foto</h3>
                <form method="POST" action="index.php?page=profil_mahasiswa" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="form-group"><label>Foto Profil</label><input type="file" name="foto" accept="image/jpeg,image/png,image/webp,image/gif"><div class="file-hint">Format: JPG, PNG, WEBP, GIF. Maksimal 2 MB.</div></div>
                    <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" value="<?= htmlspecialchars($profil['nama']) ?>" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($profil['email'] ?? '') ?>"></div>
                    <div class="form-group"><label>No. HP</label><input type="text" name="no_hp" value="<?= htmlspecialchars($profil['no_hp'] ?? '') ?>"></div>
                    <div class="form-group"><label>Alamat</label><textarea name="alamat" rows="2"><?= htmlspecialchars($profil['alamat'] ?? '') ?></textarea></div>
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeModal('editProfilModal')">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Ganti Kata Sandi -->
        <div id="gantiPasswordModal" class="modal-backdrop">
            <div class="modal-box">
                <h3>Ganti Kata Sandi</h3>
                <form method="POST" action="index.php?page=profil_mahasiswa">
                    <input type="hidden" name="action" value="change_password">
                    <div class="form-group"><label>Password Lama</label><input type="password" name="old_password" required></div>
                    <div class="form-group"><label>Password Baru</label><input type="password" name="new_password" required minlength="6"></div>
                    <div class="form-group"><label>Konfirmasi Password Baru</label><input type="password" name="confirm_password" required minlength="6"></div>
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeModal('gantiPasswordModal')">Batal</button>
                        <button type="submit" class="btn btn-primary">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
        <?php else: ?>
            <div class="card">Data profil mahasiswa untuk akun <strong><?= htmlspecialchars($_SESSION['user']['nama_lengkap'] ?? '') ?></strong> belum terhubung ke tabel mahasiswa.</div>
        <?php endif; ?>
    </div>
    <script src="assets/js/app.js"></script>
</body>
</html>
