<?php
// Konfigurasi database dengan dukungan variabel lingkungan Railway / Heroku
define('DB_HOST', getenv('MYSQLHOST') ?: (getenv('DB_HOST') ?: 'sql211.infinityfree.com'));
define('DB_PORT', getenv('MYSQLPORT') ?: (getenv('DB_PORT') ?: '3306'));
define('DB_NAME', getenv('MYSQLDATABASE') ?: (getenv('DB_NAME') ?: 'if0_42040776_data_alumni'));
define('DB_USER', getenv('MYSQLUSER') ?: (getenv('DB_USER') ?: 'if0_42040776'));
define('DB_PASS', getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : (getenv('DB_PASS') !== false ? getenv('DB_PASS') : '7Xpi717b6j1q6z'));

// Menentukan BASE_URL secara dinamis agar berjalan mulus di localhost maupun production tanpa ubah config
if (isset($_SERVER['HTTP_HOST'])) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    if (strpos($scriptDir, '/public') !== false) {
        $basePath = substr($scriptDir, 0, strpos($scriptDir, '/public')) . '/public/';
    } else {
        $basePath = rtrim($scriptDir, '/') . '/public/';
    }
    $basePath = str_replace('//', '/', $basePath);
    define('BASE_URL', $protocol . $host . $basePath);
} else {
    define('BASE_URL', 'http://localhost:8000/public/');
}

define('APP_NAME', 'Sistem Data Alumni');

session_start();
