<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0 text-dark">Laporan Alumni</h2>
        <p class="text-muted small mb-0">Cetak dan saring data alumni berdasarkan parameter</p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <!-- Form Filter Laporan -->
        <form method="GET" action="<?= BASE_URL ?>laporan.php" class="row g-3 align-items-end mb-4 border-bottom pb-4">
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-semibold text-secondary">Status Alumni</label>
                <select name="status" class="form-select bg-light border">
                    <option value="">-- Semua Status --</option>
                    <option value="bekerja" <?= ($filters['status'] === 'bekerja') ? 'selected' : '' ?>>Bekerja</option>
                    <option value="kuliah" <?= ($filters['status'] === 'kuliah') ? 'selected' : '' ?>>Kuliah</option>
                    <option value="berbisnis" <?= ($filters['status'] === 'berbisnis') ? 'selected' : '' ?>>Berbisnis</option>
                </select>
            </div>
            
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-semibold text-secondary">Jurusan</label>
                <select name="jurusan" class="form-select bg-light border">
                    <option value="">-- Semua Jurusan --</option>
                    <?php foreach ($listJurusan as $jur): ?>
                        <option value="<?= htmlspecialchars($jur) ?>" <?= ($filters['jurusan'] === $jur) ? 'selected' : '' ?>><?= htmlspecialchars($jur) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 col-sm-6">
                <label class="form-label small fw-semibold text-secondary">Tahun Lulus</label>
                <select name="tahun_lulus" class="form-select bg-light border">
                    <option value="">-- Semua Tahun --</option>
                    <?php foreach ($listTahunLulus as $th): ?>
                        <option value="<?= htmlspecialchars($th) ?>" <?= ($filters['tahun_lulus'] === $th) ? 'selected' : '' ?>><?= htmlspecialchars($th) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4 col-sm-6">
                <label class="form-label small fw-semibold text-secondary">Kata Kunci</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control bg-light border-start-0" 
                           placeholder="Cari NIM, nama, pekerjaan..."
                           value="<?= htmlspecialchars($filters['q']) ?>">
                </div>
            </div>

            <div class="col-12 d-flex justify-content-between flex-wrap gap-2 mt-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-funnel-fill"></i> Terapkan Filter
                    </button>
                    <?php if (array_filter($filters)): ?>
                        <a href="<?= BASE_URL ?>laporan.php" class="btn btn-outline-secondary d-flex align-items-center gap-2">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-2">
                    <?php 
                    $queryString = http_build_query($filters); 
                    ?>
                    <a href="<?= BASE_URL ?>laporan.php?<?= $queryString ?>&export=pdf" class="btn btn-danger d-flex align-items-center gap-2 shadow-sm" target="_blank">
                        <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
                    </a>
                    <a href="<?= BASE_URL ?>laporan.php?<?= $queryString ?>&export=excel" class="btn btn-success d-flex align-items-center gap-2 shadow-sm">
                        <i class="bi bi-file-earmark-spreadsheet-fill"></i> Export CSV / Excel
                    </a>
                </div>
            </div>
        </form>

        <p class="text-secondary small mb-3">
            Menampilkan data alumni: <span class="badge bg-primary px-2.5 py-1.5 fs-7"><?= count($alumniData) ?></span>
        </p>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-secondary fw-semibold">
                    <tr>
                        <th class="py-3 px-3">#</th>
                        <th class="py-3 text-center" style="width: 60px;">Foto</th>
                        <th class="py-3">NIM</th>
                        <th class="py-3">Nama</th>
                        <th class="py-3">Jurusan</th>
                        <th class="py-3">Angkatan</th>
                        <th class="py-3">Lulus</th>
                        <th class="py-3">No HP</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Pekerjaan</th>
                        <th class="py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($alumniData)): ?>
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                Tidak ada data alumni yang cocok dengan filter.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($alumniData as $i => $item): ?>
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
                                <td><?= htmlspecialchars($item['tahun_lulus']) ?></td>
                                <td><?= htmlspecialchars($item['no_hp'] ?: '-') ?></td>
                                <td>
                                    <?php if ($item['email']): ?>
                                        <a href="mailto:<?= htmlspecialchars($item['email']) ?>" class="text-decoration-none text-primary">
                                            <?= htmlspecialchars($item['email']) ?>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($item['pekerjaan'] ?: '-') ?></td>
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

        <!-- Pagination UI -->
        <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center mb-0">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo; Sebelumnya</span>
                    </a>
                </li>
                
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= ($p == $page) ? 'active' : '' ?>">
                        <a class="page-link shadow-sm" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" aria-label="Next">
                        <span aria-hidden="true">Berikutnya &raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
