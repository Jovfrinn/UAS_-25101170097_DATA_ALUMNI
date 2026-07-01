<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../model/User.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('index.php');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->input('username');
            $password = $this->input('password');

            if (empty($username) || empty($password)) {
                $error = 'Username dan password wajib diisi.';
            } else {
                $user = $this->userModel->attempt($username, $password);
                if ($user) {
                    Auth::login($user);
                    $this->redirect('index.php');
                } else {
                    $error = 'Username atau password salah.';
                }
            }
        }

        $this->view('auth/login', ['error' => $error]);
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect('index.php');
        }

        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->input('username');
            $password = $this->input('password');
            $confirmPassword = $this->input('confirm_password');
            $name = $this->input('name');

            if (empty($username) || empty($password) || empty($name)) {
                $error = 'Semua field wajib diisi.';
            } elseif (strlen($password) < 6) {
                $error = 'Password minimal 6 karakter.';
            } elseif ($password !== $confirmPassword) {
                $error = 'Konfirmasi password tidak cocok.';
            } elseif ($this->userModel->usernameExists($username)) {
                $error = 'Username sudah terdaftar, gunakan username lain.';
            } else {
                $this->userModel->register($username, $password, $name);
                $this->flash('success', 'Registrasi berhasil, silakan login.');
                $this->redirect('index.php?c=auth&a=login');
            }
        }

        $this->view('auth/register', ['error' => $error]);
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('index.php?c=auth&a=login');
    }
}
