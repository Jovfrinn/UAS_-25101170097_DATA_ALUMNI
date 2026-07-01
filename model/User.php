<?php
require_once __DIR__ . '/../core/Model.php';

class User extends Model
{
    protected string $table = 'users';

    public function findByUsername(string $username): ?array
    {
        $result = $this->query("SELECT * FROM {$this->table} WHERE username = ?", [$username])->fetch();
        return $result ?: null;
    }

    public function usernameExists(string $username): bool
    {
        return $this->findByUsername($username) !== null;
    }

    public function register(string $username, string $password, string $name): bool
    {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        return $this->query(
            "INSERT INTO {$this->table} (username, password, name, role, created_at) VALUES (?, ?, ?, 'user', NOW())",
            [$username, $hashed, $name]
        )->rowCount() > 0;
    }

    public function attempt(string $username, string $password): ?array
    {
        $user = $this->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }
}
