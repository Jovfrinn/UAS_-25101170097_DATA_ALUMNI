<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="row justify-content-center align-items-center min-vh-100" style="margin-top: -60px;">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 p-4 my-5">
            <div class="card-body">
                <div class="text-center mb-4">
                    <span class="fs-1 text-primary"><i class="bi bi-person-plus-fill"></i></span>
                    <h3 class="fw-bold mt-2">Registrasi Akun</h3>
                    <p class="text-muted small">Buat akun untuk masuk ke sistem</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>index.php?c=auth&a=register">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person-card-text"></i></span>
                            <input type="text" name="name" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required autofocus placeholder="Masukkan nama lengkap">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required placeholder="Masukkan username">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-start-0" required minlength="6" placeholder="Masukkan password (min. 6 karakter)">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key-fill"></i></span>
                            <input type="password" name="confirm_password" class="form-control bg-light border-start-0" required minlength="6" placeholder="Ulangi password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm text-uppercase fw-bold tracking-wide">
                        Daftar Baru <i class="bi bi-person-plus ms-1"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">Sudah punya akun? <a href="<?= BASE_URL ?>index.php?c=auth&a=login" class="text-decoration-none fw-semibold text-primary">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
