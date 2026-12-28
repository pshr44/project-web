<?php
const FOLDER = __DIR__.'/../assets/uploads/';
function unggah() {
    $file = $_FILES['foto'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2097152)
        throw new DomainException('Unggah gagal. Ukuran maksimum 2 MB.');
    $ext = strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    $tipe = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];
    $tmp = $file['tmp_name'];
    if (!isset($tipe[$ext]) || (new finfo(FILEINFO_MIME_TYPE))->file($tmp)!==$tipe[$ext]
        || !@getimagesize($tmp)) throw new DomainException('Pilih gambar JPG, PNG, atau WebP yang valid.');
    $nama = bin2hex(random_bytes(16)).'.'.$ext;
    if (!move_uploaded_file($tmp,FOLDER.$nama)) throw new DomainException('Folder unggahan tidak dapat ditulis.');
    return $nama;
}
function hapusFoto($nama) {
    if ($nama) {
        $path = FOLDER . basename($nama);
        if (is_file($path)) unlink($path);
    }
}
