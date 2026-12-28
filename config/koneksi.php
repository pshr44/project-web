<?php
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax', 'use_strict_mode'=>true]);
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$uid = $_SESSION['id'] ?? 0;
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=ruang_stok;charset=utf8mb4','root','',[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    $pdo->exec("SET time_zone = '+08:00'");
} catch (PDOException $e) {
    exit('Periksa layanan MySQL, impor database.sql dan cek config/koneksi.php.');
}

function sql($query, $params = []) {
    global $pdo;
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    return $stmt;
}
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function pindah($url, $pesan = '') {
    if ($pesan !== '') $_SESSION['pesan'] = $pesan;
    header('Location: '.$url, true, 303);
    exit;
}
function token() {
    echo '<input type="hidden" name="token" value="'.h($_SESSION['token']).'">';
}
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && !hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
    http_response_code(403);
    exit('Formulir kedaluwarsa atau berkas terlalu besar. Kembali dan muat ulang halaman.');
}
set_exception_handler(function($e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Operasi gagal. Periksa koneksi dan struktur database.');
});
