<?php
require_once __DIR__ . '/config.php';

class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct()
    {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);

            // Auto migration: tambahkan atau sesuaikan kolom status menjadi enum('bekerja', 'tidak bekerja')
            $stmt = $this->connection->query("SHOW COLUMNS FROM alumni LIKE 'status'");
            if ($stmt->rowCount() === 0) {
                $this->connection->exec("ALTER TABLE alumni ADD COLUMN status ENUM('bekerja', 'tidak bekerja') NOT NULL DEFAULT 'bekerja' AFTER pekerjaan");
            } else {
                // Update data lama agar sesuai dengan ENUM yang baru
                $this->connection->exec("UPDATE alumni SET status = 'bekerja' WHERE status = 'Bekerja' OR status = 'berbisnis' OR status = 'Wirausaha' OR status NOT IN ('bekerja', 'tidak bekerja', 'kuliah', 'Kuliah')");
                $this->connection->exec("UPDATE alumni SET status = 'tidak bekerja' WHERE status = 'tidak bekerja' OR status = 'kuliah' OR status = 'Mencari Kerja' OR status = 'Kuliah'");
                $this->connection->exec("ALTER TABLE alumni MODIFY COLUMN status ENUM('bekerja', 'tidak bekerja') NOT NULL DEFAULT 'bekerja'");
            }
        } catch (PDOException $e) {
            die('Koneksi database gagal: ' . $e->getMessage());
        }
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
