<?php
require_once __DIR__ . '/../config/Database.php';

abstract class Model
{
    protected PDO $db;
    protected string $table;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function findAll(): array
    {
        return $this->query("SELECT * FROM {$this->table} ORDER BY id DESC")->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $result = $this->query("SELECT * FROM {$this->table} WHERE id = ?", [$id])->fetch();
        return $result ?: null;
    }

    public function delete(int $id): bool
    {
        return $this->query("DELETE FROM {$this->table} WHERE id = ?", [$id])->rowCount() > 0;
    }
}
