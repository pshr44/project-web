<?php
require_once __DIR__.'/../config/koneksi.php';
require_once __DIR__.'/../config/akses.php';
require_once __DIR__.'/../config/foto.php';

$script = basename($_SERVER['SCRIPT_NAME'] ?? '');
$id = $script === 'edit.php'
    ? (int)($_GET['id'] ?? 0)
    : ($script === 'tambah.php' ? 0 : (int)($_GET['id'] ?? 0));
$b = $id ? ambilBarang($id) : [];
$daftar = kategori();
if (!$daftar) pindah('kategori.php','Tambahkan kategori pertama, lalu buka menu Barang.');
$judul = $id ? 'Edit barang' : 'Tambah barang';
$nama = trim((string)($_POST['nama'] ?? $b['nama'] ?? ''));
$kat = (int)($_POST['kategori'] ?? $b['kategori_id'] ?? 0);
$batas = $_POST['batas'] ?? $b['batas'] ?? 3;
$stok = $id ? 0 : ($_POST['stok'] ?? 0);
$error = '';
$lama = null;
$foto = null;
$post = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
if ($post) {
    $baru = null;
    try {
        if (!preg_match('/^.{1,100}$/uD',$nama) || !isset($daftar[$kat]))
            throw new DomainException('Nama dan kategori wajib diisi.');
        if (angka($batas)===false || angka($stok)===false)
            throw new DomainException('Masukkan bilangan bulat 0 sampai 999999.');
        $baru = unggah();
        $pdo->beginTransaction();
        if ($id) {
            $lama = $b['foto'] ?? null;
            $foto = $baru ?? (isset($_POST['lepas']) ? null : $lama);
            sql('UPDATE barang SET nama=?,kategori_id=?,batas=?,foto=? WHERE id=?',[$nama,$kat,$batas,$foto,$id]);
        } else {
            sql('INSERT INTO barang (nama,kategori_id,batas,foto) VALUES (?,?,?,?)',[$nama,$kat,$batas,$baru]);
            if ($stok) sql("INSERT INTO mutasi (barang_id,jumlah,catatan) VALUES (?,?,'Stok awal')",[$pdo->lastInsertId(),$stok]);
        }
        $pdo->commit();
        if ($id && $lama!==$foto) hapusFoto($lama);
        pindah('dashboard.php','Barang disimpan.');
    } catch (DomainException $e) {
        $error = $e->getMessage();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        hapusFoto($baru);
        if ($e->getCode()!=23000) throw $e;
        $error = 'Periksa kategori dan pastikan nama barang belum dipakai dalam kategori tersebut.';
    }
}
awal($judul,'dashboard');
?>
<section class="card pad narrow">
<h1><?=$judul?></h1><?php gagal($error) ?>
<form class="stack" method="post" enctype="multipart/form-data"><?php token() ?>
<label>Nama barang<input name="nama" required maxlength="100" value="<?=h($nama)?>"></label>
<label>Kategori<select name="kategori" required><option value="">Pilih kategori</option><?php opsi($daftar,$kat) ?></select></label>
<?php if(!$id): ?><label>Stok awal<input type="number" required name="stok" min="0" max="999999" value="<?=h($stok)?>"></label>
<?php else: ?><a href="stok.php?id=<?=$id?>">Catat stok masuk atau keluar →</a><?php endif ?>
<label>Batas stok menipis<input type="number" required name="batas" min="0" max="999999" value="<?=h($batas)?>"></label>
<label>Foto barang (opsional)<input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"></label>
<span>JPG, PNG atau WebP hingga 2 MB.</span>
<?php if(!empty($b['foto'])): ?><label><img src="../assets/uploads/<?=h($b['foto'])?>" alt="Foto sekarang"> <input type="checkbox" name="lepas"> Hapus foto lama</label><?php endif ?>
<div class="actions"><button>Simpan barang</button><a href="dashboard.php">Batal</a></div>
</form></section>
<?php akhir() ?>
