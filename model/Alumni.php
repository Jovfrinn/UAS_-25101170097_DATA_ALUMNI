<?php
require_once __DIR__ . '/../core/Model.php';

class Alumni extends Model
{
    protected string $table = 'alumni';

    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table}
                (nim, nama, jurusan, angkatan, tahun_lulus, no_hp, email, alamat, pekerjaan, status, foto, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";
        return $this->query($sql, [
            $data['nim'], $data['nama'], $data['jurusan'], $data['angkatan'],
            $data['tahun_lulus'], $data['no_hp'], $data['email'], $data['alamat'], $data['pekerjaan'],
            $data['status'] ?? 'bekerja',
            $data['foto'] ?? null,
        ])->rowCount() > 0;
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET
                nim = ?, nama = ?, jurusan = ?, angkatan = ?, tahun_lulus = ?,
                no_hp = ?, email = ?, alamat = ?, pekerjaan = ?, status = ?, foto = ?, updated_at = NOW()
                WHERE id = ?";
        $stmt = $this->query($sql, [
            $data['nim'], $data['nama'], $data['jurusan'], $data['angkatan'],
            $data['tahun_lulus'], $data['no_hp'], $data['email'], $data['alamat'], $data['pekerjaan'],
            $data['status'] ?? 'bekerja',
            $data['foto'] ?? null,
            $id,
        ]);
        return $stmt !== false;
    }

    public function nimExists(string $nim, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $result = $this->query(
                "SELECT id FROM {$this->table} WHERE nim = ? AND id != ?",
                [$nim, $excludeId]
            )->fetch();
        } else {
            $result = $this->query("SELECT id FROM {$this->table} WHERE nim = ?", [$nim])->fetch();
        }
        return $result !== false;
    }

    public function search(string $keyword): array
    {
        $keyword = "%{$keyword}%";
        $sql = "SELECT * FROM {$this->table}
                WHERE nim LIKE ? OR nama LIKE ? OR jurusan LIKE ?
                   OR angkatan LIKE ? OR pekerjaan LIKE ? OR email LIKE ?
                ORDER BY id DESC";
        return $this->query($sql, [$keyword, $keyword, $keyword, $keyword, $keyword, $keyword])->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->query("SELECT COUNT(*) as total FROM {$this->table}")->fetch()['total'];
    }

    public function getDistinctJurusan(): array
    {
        return $this->query("SELECT DISTINCT jurusan FROM {$this->table} WHERE jurusan IS NOT NULL AND jurusan != '' ORDER BY jurusan ASC")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getDistinctTahunLulus(): array
    {
        return $this->query("SELECT DISTINCT tahun_lulus FROM {$this->table} WHERE tahun_lulus IS NOT NULL AND tahun_lulus != '' ORDER BY tahun_lulus DESC")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getFilteredAlumni(array $filters): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['jurusan'])) {
            $sql .= " AND jurusan = ?";
            $params[] = $filters['jurusan'];
        }

        if (!empty($filters['tahun_lulus'])) {
            $sql .= " AND tahun_lulus = ?";
            $params[] = $filters['tahun_lulus'];
        }

        if (!empty($filters['q'])) {
            $q = "%{$filters['q']}%";
            $sql .= " AND (nim LIKE ? OR nama LIKE ? OR jurusan LIKE ? OR angkatan LIKE ? OR pekerjaan LIKE ? OR email LIKE ?)";
            $params = array_merge($params, [$q, $q, $q, $q, $q, $q]);
        }

        $sql .= " ORDER BY id DESC";
        
        if (isset($filters['limit']) && isset($filters['offset'])) {
            $limit = (int) $filters['limit'];
            $offset = (int) $filters['offset'];
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }

        return $this->query($sql, $params)->fetchAll();
    }

    public function getFilteredAlumniCount(array $filters): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['jurusan'])) {
            $sql .= " AND jurusan = ?";
            $params[] = $filters['jurusan'];
        }

        if (!empty($filters['tahun_lulus'])) {
            $sql .= " AND tahun_lulus = ?";
            $params[] = $filters['tahun_lulus'];
        }

        if (!empty($filters['q'])) {
            $q = "%{$filters['q']}%";
            $sql .= " AND (nim LIKE ? OR nama LIKE ? OR jurusan LIKE ? OR angkatan LIKE ? OR pekerjaan LIKE ? OR email LIKE ?)";
            $params = array_merge($params, [$q, $q, $q, $q, $q, $q]);
        }

        return (int) $this->query($sql, $params)->fetch()['count'];
    }

    public function getDashboardStats(): array
    {
        $stats = [];
        $stats['total'] = (int) $this->query("SELECT COUNT(*) as c FROM {$this->table}")->fetch()['c'];
        $stats['bekerja'] = (int) $this->query("SELECT COUNT(*) as c FROM {$this->table} WHERE status = 'bekerja'")->fetch()['c'];
        $stats['tidak_bekerja'] = (int) $this->query("SELECT COUNT(*) as c FROM {$this->table} WHERE status = 'tidak bekerja'")->fetch()['c'];
        
        $sqlBulanIni = "SELECT COUNT(*) as c FROM {$this->table} 
                        WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) 
                          AND YEAR(created_at) = YEAR(CURRENT_DATE())";
        $stats['bulan_ini'] = (int) $this->query($sqlBulanIni)->fetch()['c'];
        
        return $stats;
    }

    public function getLatestAlumni(int $limit = 5): array
    {
        return $this->query("SELECT * FROM {$this->table} ORDER BY id DESC LIMIT {$limit}")->fetchAll();
    }
}
