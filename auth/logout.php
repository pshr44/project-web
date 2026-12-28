<?php
require __DIR__.'/../config/koneksi.php';

// Logout hanya boleh dilakukan melalui formulir POST yang dilindungi CSRF.
if (!$post) {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

$tokenMasuk = (string)($_POST['token'] ?? '');
$tokenSesi = (string)($_SESSION['token'] ?? '');
if ($tokenSesi === '' || !hash_equals($tokenSesi, $tokenMasuk)) {
    http_response_code(403);
    exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Lax'
    ]);
}
session_destroy();
header('Location: ../index.php', true, 303);
exit;
