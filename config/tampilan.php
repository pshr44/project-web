<?php
require_once __DIR__.'/koneksi.php';
function awal($judul, $aktif = '') {
    global $uid;
    $menu = ['dashboard'=>'Barang','kategori'=>'Kategori','stok'=>'Mutasi stok'];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=h($judul)?> · RuangStok</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header><div class="wrap bar">
<a class="brand" href="../index.php"><svg width="34" height="36" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round"><path d="M18 2 34 11 18 20 2 11Z" fill="#b8ef80"/><path d="M2 11v15l16 9 16-9V11M18 20v15M10 16l16-9"/></svg>RuangStok</a>
<?php if ($uid): ?>
<nav><?php foreach($menu as $key=>$label): ?>
<a href="<?=$key?>.php" class="<?=$aktif===$key?'aktif':''?>"><?=$label?></a>
<?php endforeach ?></nav>
<form method="post" action="../auth/logout.php" class="user"><?php token() ?><span><?=h($_SESSION['username'])?></span><button class="soft">Keluar</button></form>
<?php endif ?>
</div></header>
<main class="wrap">
<?php if(isset($_SESSION['pesan'])): ?><p role="status"><?=h($_SESSION['pesan'])?></p><?php unset($_SESSION['pesan']); endif;
}
function akhir() { ?>
</main><footer class="wrap">RuangStok &nbsp; / &nbsp; Pasha Rakhman &nbsp; · &nbsp; 2511102441108</footer>
</body></html>
<?php }
function gagal($error) {
    if ($error) echo '<p role="alert">'.h($error).'</p>';
}
