<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0 text-dark">Dashboard</h2>
        <p class="text-muted small mb-0">Ringkasan data dan aktivitas sistem alumni</p>
    </div>
</div>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <!-- Card 1: Total Anggota -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold d-block text-uppercase tracking-wider">Total Anggota</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $stats['total'] ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 2: Total Bekerja -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-briefcase-fill fs-3"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold d-block text-uppercase tracking-wider">Total Bekerja</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $stats['bekerja'] ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Tidak Bekerja -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-exclamation-octagon-fill fs-3"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold d-block text-uppercase tracking-wider">Tidak Bekerja</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $stats['tidak_bekerja'] ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4: Baru Bulan Ini -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100 bg-white">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-calendar-check-fill fs-3"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-semibold d-block text-uppercase tracking-wider">Baru Bulan Ini</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $stats['bulan_ini'] ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Terbaru -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark">5 Data Alumni Terbaru</h5>
        <a href="<?= BASE_URL ?>index.php?c=alumni&a=index" class="text-decoration-none small fw-semibold text-primary">Lihat Semua Data <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-secondary fw-semibold">
                    <tr>
                        <th class="py-3 px-3" style="width: 50px;">#</th>
                        <th class="py-3 text-center" style="width: 60px;">Foto</th>
                        <th class="py-3">NIM</th>
                        <th class="py-3">Nama</th>
                        <th class="py-3">Jurusan</th>
                        <th class="py-3">Angkatan</th>
                        <th class="py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($latestAlumni)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                Belum ada data alumni terdaftar.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($latestAlumni as $i => $item): ?>
                            <tr>
                                <td class="px-3 text-secondary"><?= $i + 1 ?></td>
                                <td class="text-center">
                                    <?php 
                                    $avatarUrl = !empty($item['foto']) 
                                        ? BASE_URL . 'uploads/' . htmlspecialchars($item['foto']) 
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($item['nama']) . '&background=random&color=fff';
                                    ?>
                                    <a href="<?= $avatarUrl ?>" target="_blank">
                                        <img src="<?= $avatarUrl ?>" 
                                             alt="Foto" class="rounded shadow-sm" style="width: 40px; height: 40px; object-fit: cover; border: 1px solid #dee2e6;">
                                    </a>
                                </td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($item['nim']) ?></td>
                                <td><?= htmlspecialchars($item['nama']) ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1"><?= htmlspecialchars($item['jurusan']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($item['angkatan']) ?></td>
                                <td class="text-center">
                                    <?php
                                    $status = $item['status'] ?? 'bekerja';
                                    $badgeClass = ($status === 'bekerja') ? 'bg-success text-white' : 'bg-danger text-white';
                                    $statusLabel = ($status === 'bekerja') ? 'Bekerja' : 'Tidak Bekerja';
                                    ?>
                                    <span class="badge <?= $badgeClass ?> px-2.5 py-1.5 fs-7 rounded-pill">
                                        <?= $statusLabel ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
