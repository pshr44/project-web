<?php
require __DIR__.'/../config/tampilan.php';
if ($uid) pindah('../pages/dashboard.php');
$daftar = $daftar ?? false;
$judul = $daftar ? 'Buat akun' : 'Masuk';
$nama = trim($_POST['username'] ?? '');
$error = '';
if ($post) {
    $sandi = $_POST['sandi'] ?? '';
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,32}$/D',$nama) || strlen($sandi)<8 || strlen($sandi)>72) {
        $error = 'Periksa format username dan panjang kata sandi (8–72 byte).';
    } elseif ($daftar) {
        try {
            sql('INSERT INTO pengguna(username,sandi) VALUES (?,?)',[$nama,password_hash($sandi,PASSWORD_DEFAULT)]);
            pindah('login.php','Akun berhasil dibuat. Silakan masuk.');
        } catch (PDOException $e) {
            if ($e->getCode() != 23000) throw $e;
            $error = 'Username sudah digunakan.';
        }
    } else {
        $akun = sql('SELECT * FROM pengguna WHERE username=?',[$nama])->fetch();
        if ($akun && password_verify($sandi,$akun['sandi'])) {
            // Buat ID sesi dan token CSRF baru setelah autentikasi berhasil.
            session_regenerate_id(true);
            $_SESSION = [
                'id' => $akun['id'],
                'username' => $akun['username'],
                'token' => bin2hex(random_bytes(32))
            ];
            pindah('../pages/dashboard.php');
        }
        $error = 'Username atau kata sandi salah.';
    }
}
awal($judul);
?>
<section class="login card">
<div class="cover">
<small>INVENTARIS BARANG</small>
<h1>Stok barang <br>dalam satu <br>tempat.</h1>
<svg viewBox="0 0 320 130" aria-hidden="true">
<defs><g id="box" stroke="#152f29" stroke-width="2" stroke-linejoin="round"><path fill="currentColor" d="M0 21 46 0 92 21 92 73 46 94 0 73Z"/><path fill="#fff" opacity=".42" d="M0 21 46 0 92 21 46 42Z"/><path fill="#102d27" opacity=".18" d="M46 42 92 21V73L46 94Z"/><path d="M0 21 46 42 92 21M46 42V94" fill="none"/><path d="M19 12 65 33V50L76 45V28L30 7Z" fill="#fcfff4"/><path d="M8 59 26 67M8 65 20 70"/></g></defs>
<use href="#box" x="110" y="0" color="#ffc58a"/><use href="#box" x="53" y="32" color="#b8ef80"/><use href="#box" x="168" y="32" color="#afc8ff"/>
</svg></div>
<form method="post" class="stack">
<h2><?=$judul?></h2><?php gagal($error); token() ?>
<label>Username<input required name="username" autocomplete="username" value="<?=h($nama)?>" maxlength="32" placeholder="Username kamu"></label>
<label>Kata sandi<input type="password" name="sandi" required autocomplete="<?=$daftar?'new':'current'?>-password" placeholder="Minimal 8 karakter"></label>
<?php if($daftar): ?><span>Username 3–32 karakter. Gunakan huruf Latin, angka, titik, garis bawah atau tanda hubung. Kata sandi 8–72 byte.</span><?php endif ?>
<button><?=$judul?> →</button>
<a href="<?=$daftar?'login':'register'?>.php"><?=$daftar?'Sudah punya akun? Masuk':'Belum punya akun? Daftar'?></a>
</form></section>
<?php akhir() ?>
