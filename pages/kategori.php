<?php
require __DIR__.'/../config/akses.php';
$daftar = kategori();
$id = (int)($_GET['id'] ?? 0);
if ($id && !isset($daftar[$id])) pindah('kategori.php','Kategori tidak ditemukan.');
$nama = trim($_POST['nama'] ?? $daftar[$id]['nama'] ?? '');
$error = '';
if ($post) {
    try {
        if (isset($_POST['hapus']) && $id) {
            sql('DELETE FROM kategori WHERE id=? AND pemilik=?',[$id,$uid]);
            pindah('kategori.php','Kategori dihapus.');
        }
        if (!preg_match('/^.{1,60}$/uD',$nama)) {
            $error = 'Nama kategori wajib diisi, maksimal 60 karakter.';
        } else {
            if ($id) sql('UPDATE kategori SET nama=? WHERE id=? AND pemilik=?',[$nama,$id,$uid]);
            else sql('INSERT INTO kategori(nama,pemilik) VALUES (?,?)',[$nama,$uid]);
            pindah('kategori.php','Kategori disimpan.');
        }
    } catch (PDOException $e) {
        if ($e->getCode()!=23000) throw $e;
        $error = isset($_POST['hapus'])?'Pindahkan barang ke kategori lain sebelum menghapus.':'Kategori sudah ada.';
    }
}
awal('Kategori','kategori');
?>
<h1>Kategori</h1>
<div class="grid">
<section class="card pad">
<h2><?=$id?'Edit':'Tambah'?> kategori</h2>
<?php gagal($error) ?>
<form class="stack" method="post"><?php token() ?>
<label>Nama kategori<input required maxlength="60" name="nama" value="<?=h($nama)?>" placeholder="Misalnya Elektronik"></label>
<button>Simpan kategori</button>
<?php if($id): ?><a href="kategori.php">Batal</a><?php endif ?>
</form></section>
<section class="card pad"><h2>Daftar kategori</h2>
<?php if(!$daftar): ?>Belum ada kategori.<?php endif ?>
<?php foreach($daftar as $key=>$k): ?>
<div class="line"><div><b><?=h($k['nama'])?></b><br><?=$k['total']?> jenis barang</div>
<form method="post" action="?id=<?=$key?>" class="actions"><?php token() ?>
<a href="?id=<?=$key?>">Edit</a><button class="danger" name="hapus">Hapus</button></form></div>
<?php endforeach ?></section></div>
<?php akhir() ?>
