<?php
require __DIR__.'/../config/akses.php';
$id = (int)($_GET['id'] ?? 0);
$error = '';
$arah = $_POST['arah'] ?? 'masuk';
$catatan = trim($_POST['catatan'] ?? '');
if ($post) {
    $jumlah = angka($_POST['jumlah'] ?? '',1);
    if (!$jumlah || !in_array($arah,['masuk','keluar'],true) || !preg_match('/^.{0,150}$/uD',$catatan)) {
        $error = 'Periksa jumlah (1–999999), arah dan catatan.';
    } else {
        // Kunci barang selama pemeriksaan agar dua pengeluaran tidak memakai saldo yang sama.
        $pdo->beginTransaction();
        ambilBarang($id,true);
        $saldo = sql('SELECT COALESCE(SUM(jumlah),0) FROM mutasi WHERE barang_id=?',[$id])->fetchColumn();
        $nilai = $arah==='masuk' ? $jumlah : -$jumlah;
        if ($saldo+$nilai < 0) {
            $pdo->rollBack();
            $error = 'Stok tidak mencukupi. Tersisa '.$saldo.' unit.';
        } else {
            sql('INSERT INTO mutasi(barang_id,jumlah,catatan) VALUES (?,?,?)',[$id,$nilai,$catatan]);
            $pdo->commit();
            pindah('stok.php?id='.$id,'Mutasi berhasil dicatat.');
        }
    }
}
$barang = daftarBarang();
$riwayat = sql('SELECT m.*,b.nama FROM mutasi m JOIN barang b ON m.barang_id=b.id
    JOIN kategori k ON b.kategori_id=k.id WHERE k.pemilik=? AND (?=0 OR b.id=?)
    ORDER BY m.id DESC',[$uid,$id,$id])->fetchAll();
awal('Mutasi stok','stok');
?>
<h1>Mutasi stok</h1>
<div class="grid"><section class="card pad"><h2>Catat mutasi</h2>
<?php if(!$barang): ?><a href="tambah.php">Tambahkan barang dahulu →</a>
<?php else: ?>
<form method="get"><label>Barang<select name="id"><option value="0">Semua barang</option>
<?php foreach ($barang as $b): ?>
<option value="<?=$b['id']?>" <?=$id==$b['id']?'selected':''?>><?=h($b['nama'].' · '.$b['kategori'].' ('.$b['stok'].')')?></option>
<?php endforeach ?></select></label><button class="soft">Tampilkan</button></form>
<?php gagal($error); if($id): $pilih=ambilBarang($id); ?>
<form method="post" class="stack lineform" action="?id=<?=$id?>"><?php token() ?>
<b><?=h($pilih['nama'])?></b>
<label>Jenis mutasi<select name="arah"><option value="masuk">Masuk (+)</option><option value="keluar" <?=$arah==='keluar'?'selected':''?>>Keluar (−)</option></select></label>
<label>Jumlah unit<input type="number" name="jumlah" min="1" max="999999" required></label>
<label>Catatan<input name="catatan" maxlength="150" value="<?=h($catatan)?>"></label>
<button>Simpan mutasi</button></form>
<?php else: ?><p>Pilih barang lalu klik Tampilkan untuk mencatat stok.</p><?php endif; endif ?>
</section><section class="card pad"><h2>Riwayat stok</h2>
<?php if(!$riwayat): ?>Belum ada mutasi.<?php endif ?>
<?php foreach($riwayat as $m): ?>
<div class="line"><div><b><?=h($m['nama'])?></b><br><?=h($m['catatan'])?>
<div class="time"><?=date('d/m/Y · H:i',strtotime($m['waktu']))?> WITA</div></div>
<span class="tag <?=$m['jumlah']<0?'Habis':''?>"><?=sprintf('%+d',$m['jumlah'])?></span></div>
<?php endforeach ?></section></div>
<?php akhir() ?>
