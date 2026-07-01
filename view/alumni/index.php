<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0 text-dark">Data Alumni</h2>
        <p class="text-muted small mb-0">Kelola informasi data alumni dengan mudah</p>
    </div>
    <?php if (Auth::isAdmin()): ?>
    <div>
        <a href="<?= BASE_URL ?>index.php?c=alumni&a=create" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah Alumni
        </a>
    </div>
    <?php endif; ?>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <!-- Toolbar: Pencarian -->
        <div class="row g-3 align-items-center mb-4">
            <div class="col-12 col-md-6">
                <form method="GET" action="<?= BASE_URL ?>index.php" class="d-flex gap-2">
                    <input type="hidden" name="c" value="alumni">
                    <input type="hidden" name="a" value="index">
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control bg-light border-start-0" 
                               placeholder="Cari NIM, nama, jurusan, angkatan..."
                               value="<?= htmlspecialchars($keyword) ?>">
                        <?php if ($keyword): ?>
                            <a href="<?= BASE_URL ?>index.php?c=alumni&a=index" class="btn btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-secondary px-4">Cari</button>
                </form>
            </div>
        </div>

        <p class="text-secondary small mb-3">
            Total data: <span class="badge bg-primary px-2.5 py-1.5 fs-7"><?= count($alumni) ?></span>
            <?= $keyword ? " (hasil pencarian dari total <strong>{$total}</strong> data)" : '' ?>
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
                        <?php if (Auth::isAdmin()): ?>
                        <th class="py-3 text-center" style="width: 130px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($alumni)): ?>
                        <tr>
                            <td colspan="<?= Auth::isAdmin() ? '12' : '11' ?>" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                Tidak ada data alumni ditemukan.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($alumni as $i => $item): ?>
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
                                <?php if (Auth::isAdmin()): ?>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="<?= BASE_URL ?>index.php?c=alumni&a=edit&id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-warning d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>index.php?c=alumni&a=delete&id=<?= $item['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($item['nama']) ?>?');">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </div>
                                </td>
                                <?php endif; ?>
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
                <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm" href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage - 1])) ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo; Sebelumnya</span>
                    </a>
                </li>
                
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= ($p == $currentPage) ? 'active' : '' ?>">
                        <a class="page-link shadow-sm" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link shadow-sm" href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage + 1])) ?>" aria-label="Next">
                        <span aria-hidden="true">Berikutnya &raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
