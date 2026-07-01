<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f6f8fc;
            color: #2D3748;
        }
        .sidebar {
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            min-height: 100vh;
            color: #cbd5e1;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .sidebar .nav-link.active {
            background-color: #4f46e5;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .table-responsive {
            border-radius: 12px;
            overflow-x: auto;
        }
        .table th, .table td {
            white-space: nowrap;
        }
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }
        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }
        .btn-danger {
            background-color: #ef4444;
            border-color: #ef4444;
        }
        .btn-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
        }
        .form-control:focus, .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 4px rgba(129, 140, 248, 0.15);
        }
        .mobile-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }
    </style>
</head>
<body>
<?php if (Auth::check()): ?>
<!-- Header khusus mobile -->
<div class="mobile-header d-md-none text-white p-3 d-flex justify-content-between align-items-center shadow-sm">
    <span class="fw-bold tracking-tight">🎓 <?= APP_NAME ?></span>
    <button class="btn btn-dark border-0 btn-sm text-white" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <i class="bi bi-list fs-3"></i>
    </button>
</div>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse shadow-sm" id="sidebarMenu">
            <div class="position-sticky pt-4 d-flex flex-column justify-content-between h-100" style="min-height: calc(100vh - 20px);">
                <div>
                    <a class="d-none d-md-flex align-items-center gap-2 text-white fs-5 px-3 py-2 fw-bold text-uppercase text-decoration-none lh-sm" href="<?= BASE_URL ?>index.php?c=alumni&a=index" style="white-space: normal;">
                        <span>🎓</span> <?= APP_NAME ?>
                    </a>
                    <hr class="text-white-50 d-none d-md-block my-3">
                    <?php 
                    $isLaporan = (strpos($_SERVER['SCRIPT_NAME'], 'laporan.php') !== false); 
                    $action = $_GET['a'] ?? 'dashboard';
                    $isDashboard = (!$isLaporan && $action === 'dashboard');
                    $isDataAlumni = (!$isLaporan && ($action === 'index' || $action === 'create' || $action === 'edit'));
                    ?>
                    <ul class="nav flex-column gap-2 px-2 mt-2">
                        <li class="nav-item">
                            <a class="nav-link <?= $isDashboard ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?c=alumni&a=dashboard">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $isDataAlumni ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php?c=alumni&a=index">
                                <i class="bi bi-people-fill"></i> Data Alumni
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $isLaporan ? 'active' : '' ?>" href="<?= BASE_URL ?>laporan.php">
                                <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="mb-4 px-3 mt-5">
                    <div class="text-white-50 small mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-person-circle fs-5"></i> 
                        <span class="text-truncate" style="max-width: 120px;"><?= htmlspecialchars(Auth::user()['name']) ?></span>
                    </div>
                    <a href="<?= BASE_URL ?>index.php?c=auth&a=logout" class="btn btn-danger w-100 btn-sm rounded-pill text-white px-3 py-2 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </nav>
        
        <!-- Main Content Area -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
<?php else: ?>
<main class="container py-5">
<?php endif; ?>
