<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0 text-dark"><?= $mode === 'create' ? 'Tambah Alumni' : 'Edit Alumni' ?></h2>
        <p class="text-muted small mb-0">Isi data alumni dengan lengkap dan benar</p>
    </div>
    <a href="<?= BASE_URL ?>index.php?c=alumni&a=index" class="btn btn-outline-secondary d-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-body p-4">
        <form method="POST" action="<?= BASE_URL ?>index.php?c=alumni&a=<?= $mode ?><?= $mode === 'edit' ? '&id=' . $item['id'] : '' ?>" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary">NIM <span class="text-danger">*</span></label>
                    <input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($item['nim'] ?? '') ?>" required placeholder="Masukkan NIM">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($item['nama'] ?? '') ?>" required placeholder="Masukkan nama lengkap">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold text-secondary">Jurusan <span class="text-danger">*</span></label>
                    <input type="text" name="jurusan" class="form-control" value="<?= htmlspecialchars($item['jurusan'] ?? '') ?>" required placeholder="Contoh: Teknik Informatika">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold text-secondary">Angkatan <span class="text-danger">*</span></label>
                    <input type="text" name="angkatan" class="form-control" value="<?= htmlspecialchars($item['angkatan'] ?? '') ?>" required placeholder="Contoh: 2021">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold text-secondary">Tahun Lulus <span class="text-danger">*</span></label>
                    <input type="text" name="tahun_lulus" class="form-control" value="<?= htmlspecialchars($item['tahun_lulus'] ?? '') ?>" required placeholder="Contoh: 2025">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary">No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($item['no_hp'] ?? '') ?>" placeholder="Contoh: 08123456789">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($item['email'] ?? '') ?>" placeholder="Contoh: nama@domain.com">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary">Pekerjaan</label>
                    <input type="text" name="pekerjaan" class="form-control" value="<?= htmlspecialchars($item['pekerjaan'] ?? '') ?>" placeholder="Contoh: Software Engineer">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold text-secondary">Status <span class="text-danger">*</span></label>
                    <?php $statusValue = $item['status'] ?? 'bekerja'; ?>
                    <select name="status" class="form-select" required>
                        <option value="bekerja" <?= $statusValue === 'bekerja' ? 'selected' : '' ?>>Bekerja</option>
                        <option value="tidak bekerja" <?= $statusValue === 'tidak bekerja' ? 'selected' : '' ?>>Tidak Bekerja</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap alumni"><?= htmlspecialchars($item['alamat'] ?? '') ?></textarea>
            </div>

            <div class="row align-items-center mb-4">
                <div class="col-md-8 mb-3 mb-md-0">
                    <label class="form-label fw-semibold text-secondary">Foto Diri</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <div class="form-text">Format yang diperbolehkan: JPG, JPEG, PNG, GIF. Maksimal 2MB.</div>
                </div>
                <div class="col-md-4 d-flex justify-content-center">
                    <?php if (!empty($item['foto'])): ?>
                        <div class="text-center">
                            <span class="d-block small text-muted mb-1">Foto Saat Ini</span>
                            <img src="<?= BASE_URL . 'uploads/' . htmlspecialchars($item['foto']) ?>" 
                                 alt="Foto Alumni" class="img-thumbnail rounded shadow-sm" style="max-height: 100px;">
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted border rounded p-3 w-100" style="max-width: 150px; border-style: dashed !important; background-color: #fafafa;">
                            <i class="bi bi-person-bounding-box fs-3 d-block text-secondary"></i>
                            <span class="d-block small mt-1" style="font-size: 11px;">Belum ada foto</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= BASE_URL ?>index.php?c=alumni&a=index" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4 d-flex align-items-center gap-2">
                    <i class="bi bi-save"></i> <?= $mode === 'create' ? 'Simpan Data' : 'Update Data' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
