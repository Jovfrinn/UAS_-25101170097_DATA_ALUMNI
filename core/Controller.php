<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Auth.php';

abstract class Controller
{
    /**
     * Render view dengan data (data di-extract jadi variabel)
     */
    protected function view(string $viewPath, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../view/' . $viewPath . '.php';
        if (!file_exists($viewFile)) {
            die("View tidak ditemukan: {$viewPath}");
        }
        require $viewFile;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }

    protected function requireLogin(): void
    {
        if (!Auth::check()) {
            $this->redirect('index.php?c=auth&a=login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if (!Auth::isAdmin()) {
            $this->flash('error', 'Akses ditolak. Anda tidak memiliki hak akses untuk melakukan tindakan tersebut.');
            $this->redirect('index.php?c=alumni&a=index');
        }
    }

    protected function input(string $key, $default = null)
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    protected function flash(string $key, ?string $message = null)
    {
        if ($message !== null) {
            $_SESSION['flash'][$key] = $message;
            return;
        }
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
}
