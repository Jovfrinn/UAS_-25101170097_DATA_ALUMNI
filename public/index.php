<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Auth.php';

$controllerMap = [
    'auth'   => __DIR__ . '/../controller/AuthController.php',
    'alumni' => __DIR__ . '/../controller/AlumniController.php',
];

$classMap = [
    'auth'   => 'AuthController',
    'alumni' => 'AlumniController',
];

$defaultActionMap = [
    'auth'   => 'login',
    'alumni' => 'dashboard',
];

$c = $_GET['c'] ?? ($controller ?? 'alumni');
$a = $_GET['a'] ?? null;

if (!isset($controllerMap[$c])) {
    http_response_code(404);
    die('Controller tidak ditemukan.');
}

require_once $controllerMap[$c];

$action = $a ?: $defaultActionMap[$c];
$className = $classMap[$c];

if (!method_exists($className, $action)) {
    http_response_code(404);
    die('Action tidak ditemukan.');
}

$instance = new $className();
$instance->$action();
