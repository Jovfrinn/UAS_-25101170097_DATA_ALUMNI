<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../model/Alumni.php';
require_once __DIR__ . '/../lib/SimplePDF.php';
require_once __DIR__ . '/../lib/ExcelExporter.php';

class AlumniController extends Controller
{
    private Alumni $alumniModel;

    public function __construct()
    {
        $this->requireLogin();
        $this->alumniModel = new Alumni();
    }

    public function dashboard(): void
    {
        $stats = $this->alumniModel->getDashboardStats();
        $latestAlumni = $this->alumniModel->getLatestAlumni(5);

        $this->view('alumni/dashboard', [
            'stats'        => $stats,
            'latestAlumni' => $latestAlumni,
        ]);
    }

    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 7;
        $offset = ($page - 1) * $limit;

        $filters = [
            'q'      => $keyword,
            'limit'  => $limit,
            'offset' => $offset
        ];

        $data = $this->alumniModel->getFilteredAlumni($filters);
        $totalCount = $this->alumniModel->getFilteredAlumniCount($filters);
        $totalPages = ceil($totalCount / $limit);

        $this->view('alumni/index', [
            'alumni'      => $data,
            'keyword'     => $keyword,
            'total'       => $totalCount,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'success'     => $this->flash('success'),
            'error'       => $this->flash('error'),
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->collectInput();

            if ($error = $this->validate($data)) {
                // error sudah ke-set
            } elseif ($this->alumniModel->nimExists($data['nim'])) {
                $error = 'NIM sudah terdaftar.';
            } else {
                $foto = $this->handleUpload($_FILES['foto'] ?? [], null, $error);
                if ($error === null) {
                    $data['foto'] = $foto;
                    $this->alumniModel->create($data);
                    $this->flash('success', 'Data alumni berhasil ditambahkan.');
                    $this->redirect('index.php?c=alumni&a=index');
                }
            }
        }

        $this->view('alumni/form', ['mode' => 'create', 'error' => $error, 'item' => $_POST ?? []]);
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        $item = $this->alumniModel->findById($id);
        if (!$item) {
            $this->flash('success', 'Data tidak ditemukan.');
            $this->redirect('index.php?c=alumni&a=index');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->collectInput();

            if ($error = $this->validate($data)) {
                // error sudah ke-set
            } elseif ($this->alumniModel->nimExists($data['nim'], $id)) {
                $error = 'NIM sudah digunakan alumni lain.';
            } else {
                $foto = $this->handleUpload($_FILES['foto'] ?? [], $item['foto'], $error);
                if ($error === null) {
                    $data['foto'] = $foto;
                    $this->alumniModel->update($id, $data);
                    $this->flash('success', 'Data alumni berhasil diperbarui.');
                    $this->redirect('index.php?c=alumni&a=index');
                }
            }
            $item = array_merge($item, $data);
        }

        $this->view('alumni/form', ['mode' => 'edit', 'error' => $error, 'item' => $item]);
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            $item = $this->alumniModel->findById($id);
            if ($item && !empty($item['foto'])) {
                $filePath = __DIR__ . '/../public/uploads/' . $item['foto'];
                if (file_exists($filePath) && is_file($filePath)) {
                    unlink($filePath);
                }
            }
            $this->alumniModel->delete($id);
            $this->flash('success', 'Data alumni berhasil dihapus.');
        }
        $this->redirect('index.php?c=alumni&a=index');
    }

    private function handleUpload(array $file, ?string $oldPhoto = null, ?string &$error = null): ?string
    {
        if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return $oldPhoto;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'Gagal mengunggah foto diri.';
            return null;
        }

        // Validasi ukuran (max 2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran foto maksimal adalah 2MB.';
            return null;
        }

        // Validasi ekstensi
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($ext, $allowedExtensions)) {
            $error = 'Format foto harus berupa JPG, JPEG, PNG, atau GIF.';
            return null;
        }

        // Validasi MIME type menggunakan fileinfo jika tersedia
        if (function_exists('mime_content_type')) {
            $mimeType = mime_content_type($file['tmp_name']);
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            if (!in_array($mimeType, $allowedMimes)) {
                $error = 'Berkas yang diunggah bukan gambar yang valid.';
                return null;
            }
        }

        $uploadDir = __DIR__ . '/../public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newFilename = 'alumni_' . uniqid() . '.' . $ext;
        $destination = $uploadDir . $newFilename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            if ($oldPhoto) {
                $oldPath = $uploadDir . $oldPhoto;
                if (file_exists($oldPath) && is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            return $newFilename;
        }

        $error = 'Gagal menyimpan foto ke server.';
        return null;
    }

    private function collectInput(): array
    {
        return [
            'nim'         => $this->input('nim'),
            'nama'        => $this->input('nama'),
            'jurusan'     => $this->input('jurusan'),
            'angkatan'    => $this->input('angkatan'),
            'tahun_lulus' => $this->input('tahun_lulus'),
            'no_hp'       => $this->input('no_hp'),
            'email'       => $this->input('email'),
            'alamat'      => $this->input('alamat'),
            'pekerjaan'   => $this->input('pekerjaan'),
            'status'      => $this->input('status', 'bekerja'),
        ];
    }

    private function validate(array $data): ?string
    {
        foreach (['nim', 'nama', 'jurusan', 'angkatan', 'tahun_lulus', 'status'] as $field) {
            if (empty($data[$field])) {
                return 'Field wajib (NIM, Nama, Jurusan, Angkatan, Tahun Lulus, Status) tidak boleh kosong.';
            }
        }
        if (!in_array($data['status'], ['bekerja', 'kuliah', 'berbisnis'])) {
            return 'Status alumni tidak valid.';
        }
        if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Format email tidak valid.';
        }
        return null;
    }
}
