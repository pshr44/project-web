<?php
require __DIR__.'/../config/akses.php';
require __DIR__.'/../config/foto.php';
$id = (int)($_GET['id'] ?? 0);
$b = ambilBarang($id);
if ($post) {
    sql('DELETE FROM barang WHERE id=?',[$id]);
    hapusFoto($b['foto']);
    pindah('dashboard.php','Barang dihapus.');
}
awal('Hapus barang','dashboard');
?>
<section class="card pad narrow"><h2>Hapus <?=h($b['nama'])?>?</h2>
<p>Foto dan seluruh riwayat stok barang ini akan ikut terhapus secara permanen.</p>
<form method="post" class="actions"><?php token() ?><button class="danger">Ya, hapus</button><a href="dashboard.php">Batal</a></form>
</section>
<?php akhir() ?>
