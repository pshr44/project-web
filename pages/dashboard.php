<?php
require __DIR__.'/../config/akses.php';
$q = trim($_GET['q'] ?? '');
$kat = (int)($_GET['kat'] ?? 0);
$daftar = daftarBarang($q,$kat);
$tipis = $habis = 0;
foreach ($daftar as $b) {
    if (!$b['stok']) $habis++;
    elseif ($b['stok'] <= $b['batas']) $tipis++;
}
awal('Inventaris','dashboard');
?>
<section>
<div class="row"><div><small>RINGKASAN STOK</small><h1>Inventaris barang</h1></div>
<a class="btn" href="tambah.php">＋ Tambah barang</a></div>
<div class="stats">
<?php foreach (['Jenis barang'=>count($daftar),'Total unit'=>array_sum(array_column($daftar,'stok')),'Menipis'=>$tipis,'Habis'=>$habis] as $label=>$n): ?>
<div><?=$label?><strong><?=$n?></strong></div>
<?php endforeach ?>
</div></section>
<section class="card">
<form class="filters" method="get">
<input aria-label="Cari barang" name="q" value="<?=h($q)?>" placeholder="Cari nama barang…">
<select name="kat" aria-label="Kategori"><option value="0">Semua kategori</option><?php opsi(kategori(),$kat) ?></select>
<button>Cari</button><a href="dashboard.php">Reset</a>
</form>
<?php if(!$daftar): ?><p class="empty"><?=$q!==''||$kat?'Tidak ada barang yang cocok.':'Belum ada barang. Buat kategori lalu tambahkan barang.'?></p>
<?php else: ?>
<table><thead><tr><th>Barang</th><th>Kategori</th><th>Unit</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
<?php foreach($daftar as $b):
$id = $b['id'];
$status = !$b['stok']?'Habis':($b['stok']<=$b['batas']?'Menipis':'Tersedia'); ?>
<tr><td><div class="item">
<?php if($b['foto']): ?><img alt="" src="../assets/uploads/<?=h($b['foto'])?>">
<?php else: ?><i><?=h(strtoupper(preg_replace('/^(.).*$/u','$1',$b['kategori'])))?><?=$id?></i><?php endif ?>
<b><?=h($b['nama'])?></b></div></td>
<td data-label="Kategori"><?=h($b['kategori'])?></td>
<td data-label="Unit"><b><?=$b['stok']?></b></td>
<td data-label="Status"><span class="tag <?=$status?>"><?=$status?></span></td>
<td class="actions"><a href="stok.php?id=<?=$id?>">± Stok</a><a href="edit.php?id=<?=$id?>">Edit</a><a class="red" href="hapus.php?id=<?=$id?>">Hapus</a></td></tr>
<?php endforeach ?></tbody></table>
<?php endif ?></section>
<?php akhir() ?>
