<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../model/Alumni.php';
require_once __DIR__ . '/../lib/SimplePDF.php';
require_once __DIR__ . '/../lib/ExcelExporter.php';

// Cek Login
if (!Auth::check()) {
    header('Location: ' . BASE_URL . 'index.php?c=auth&a=login');
    exit;
}

$alumniModel = new Alumni();

// Ambil data untuk opsi filter select dropdown
$listJurusan = $alumniModel->getDistinctJurusan();
$listTahunLulus = $alumniModel->getDistinctTahunLulus();

// Extract parameter filter dari GET
$filters = [
    'status'      => $_GET['status'] ?? '',
    'jurusan'     => $_GET['jurusan'] ?? '',
    'tahun_lulus' => $_GET['tahun_lulus'] ?? '',
    'q'           => trim($_GET['q'] ?? ''),
];

// Cek apakah ada request export
$export = $_GET['export'] ?? '';

// Hitung pagination untuk view
$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 7;
$offset = ($page - 1) * $limit;

if ($export === 'pdf' || $export === 'excel') {
    // Export data tanpa limit & offset
    $alumniData = $alumniModel->getFilteredAlumni($filters);
} else {
    // Tampilan view ter-paginate
    $paginatedFilters = array_merge($filters, [
        'limit'  => $limit,
        'offset' => $offset
    ]);
    $alumniData = $alumniModel->getFilteredAlumni($paginatedFilters);
}

$totalCount = $alumniModel->getFilteredAlumniCount($filters);
$totalPages = ceil($totalCount / $limit);

if ($export === 'pdf') {
    $rows = array_map(fn($a) => [
        $a['nim'], 
        $a['nama'], 
        $a['jurusan'], 
        $a['angkatan'], 
        $a['tahun_lulus'], 
        ucfirst($a['status']),
        $a['no_hp'], 
        $a['email'],
        $a['foto'] ? BASE_URL . 'uploads/' . $a['foto'] : 'https://ui-avatars.com/api/?name=' . urlencode($a['nama'])
    ], $alumniData);

    $titleFilter = 'Total data: ' . count($rows);
    $activeFilters = [];
    if (!empty($filters['status'])) $activeFilters[] = 'Status: ' . ucfirst($filters['status']);
    if (!empty($filters['jurusan'])) $activeFilters[] = 'Jurusan: ' . $filters['jurusan'];
    if (!empty($filters['tahun_lulus'])) $activeFilters[] = 'Tahun Lulus: ' . $filters['tahun_lulus'];
    if (!empty($filters['q'])) $activeFilters[] = 'Cari: "' . $filters['q'] . '"';

    if (!empty($activeFilters)) {
        $titleFilter .= ' (' . implode(', ', $activeFilters) . ')';
    }

    $pdf = new SimplePDF('Laporan Data Alumni');
    $pdf->table(
        $titleFilter,
        ['NIM', 'Nama', 'Jurusan', 'Angkatan', 'Lulus', 'Status', 'No HP', 'Email', 'Link Foto'],
        [45, 65, 60, 30, 25, 45, 55, 80, 100],
        $rows
    );
    $pdf->output('laporan-alumni-' . date('Ymd-His') . '.pdf');
    exit;
}

if ($export === 'excel') {
    $rows = array_map(fn($a) => [
        $a['nim'], 
        $a['nama'], 
        $a['jurusan'], 
        $a['angkatan'], 
        $a['tahun_lulus'],
        ucfirst($a['status']),
        $a['no_hp'], 
        $a['email'], 
        $a['alamat'], 
        $a['pekerjaan'],
        $a['foto'] ? BASE_URL . 'uploads/' . $a['foto'] : 'https://ui-avatars.com/api/?name=' . urlencode($a['nama'])
    ], $alumniData);

    $excel = new ExcelExporter(
        'Data Alumni',
        ['NIM', 'Nama', 'Jurusan', 'Angkatan', 'Tahun Lulus', 'Status', 'No HP', 'Email', 'Alamat', 'Pekerjaan', 'Link Foto'],
        $rows
    );
    $excel->output('laporan-alumni-' . date('Ymd-His') . '.csv');
    exit;
}

// Render View
include __DIR__ . '/../view/alumni/laporan.php';
