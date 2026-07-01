<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row justify-content-center align-items-center min-vh-100" style="margin-top: -60px;">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg border-0 p-4">
            <div class="card-body">
                <div class="text-center mb-4">
                    <span class="fs-1 text-primary"><i class="bi bi-shield-lock-fill"></i></span>
                    <h3 class="fw-bold mt-2">Login</h3>
                    <p class="text-muted small">Sistem Data Alumni</p>
                </div>

                <?php if ($msg = $this->flash('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>index.php?c=auth&a=login">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control bg-light border-start-0" required autofocus placeholder="Masukkan username">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-start-0" required placeholder="Masukkan password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm text-uppercase fw-bold tracking-wide">
                        Masuk <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">Belum punya akun? <a href="<?= BASE_URL ?>index.php?c=auth&a=register" class="text-decoration-none fw-semibold text-primary">Registrasi</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
