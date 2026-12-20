<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bsg06_db');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL sudah menyala dan database.sql sudah di-import.');
}

function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function flash_set($kunci, $pesan) {
    $_SESSION['flash'][$kunci] = $pesan;
}
function flash_get($kunci) {
    $pesan = $_SESSION['flash'][$kunci] ?? null;
    unset($_SESSION['flash'][$kunci]);
    return $pesan;
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_cek() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Token tidak valid. Silakan muat ulang halaman.');
    }
}

function user_login() {
    return $_SESSION['user'] ?? null;
}
function is_admin() {
    return (user_login()['role'] ?? '') === 'admin';
}
function wajib_login() {
    if (!user_login()) {
        header('Location: login.php');
        exit;
    }
}
function wajib_admin() {
    wajib_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('Halaman ini khusus admin.');
    }
}

function nav_tombol() {
    if (user_login()) {
        $href  = is_admin() ? 'admin.php' : 'pesan_saya.php';
        $label = is_admin() ? 'Panel Admin' : 'Pesan Saya';
    } else {
        $href  = 'login.php';
        $label = 'Login';
    }
    return '<a href="' . $href . '" class="btn btn-primary nav-button">' . $label . '</a>';
}

function tanggal_id($waktu) {
    return date('d/m/Y H:i', strtotime($waktu));
}

function daftar_kategori() {
    return ['Kegiatan', 'Graduation', 'Lainnya'];
}
