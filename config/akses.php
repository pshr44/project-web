<?php
require_once __DIR__.'/koneksi.php';
require_once __DIR__.'/tampilan.php';
$uid = (int)($_SESSION['id'] ?? 0);
if ($uid <= 0) pindah('../auth/login.php');
function kategori() {
    global $uid;
    $baris = sql('SELECT k.*, (SELECT COUNT(*) FROM barang WHERE kategori_id=k.id) AS total
        FROM kategori k WHERE pemilik=? ORDER BY nama', [$uid])->fetchAll();
    $hasil = [];
    foreach ($baris as $item) {
        $hasil[(int)$item['id']] = $item;
    }
    return $hasil;
}
function ambilBarang($id, $kunci = false) {
    global $uid;
    $data = sql('SELECT b.* FROM barang b JOIN kategori k ON k.id=b.kategori_id
        WHERE b.id=? AND k.pemilik=?'.($kunci?' FOR UPDATE':''),[$id,$uid])->fetch();
    if (!$data) pindah('dashboard.php','Barang tidak ditemukan.');
    return $data;
}
function daftarBarang($q='', $kat=0) {
    global $uid;
    return sql('SELECT b.*, k.nama AS kategori,
        COALESCE((SELECT SUM(jumlah) FROM mutasi WHERE barang_id=b.id),0) AS stok
        FROM barang b JOIN kategori k ON k.id=b.kategori_id
        WHERE k.pemilik=? AND b.nama LIKE ? AND (?=0 OR k.id=?) ORDER BY b.id DESC',
        [$uid,"%$q%",$kat,$kat])->fetchAll();
}
function angka($nilai, $min=0) {
    return filter_var($nilai,FILTER_VALIDATE_INT,['options'=>['min_range'=>$min,'max_range'=>999999]]);
}
function opsi($daftar,$pilih) {
    foreach ($daftar as $id=>$data) {
        echo '<option value="'.$id.'" '.($id==$pilih?'selected':'').'>'.h($data['nama']).'</option>';
    }
}
