# RuangStok — Sistem Manajemen Inventaris Barang

**Pasha Rakhman · 2511102441108 · Pemrograman Web Dasar**

RuangStok mencatat persediaan barang per akun. Pengguna dapat mengelola kategori dan barang, mengunggah foto, mencari barang, serta mencatat stok masuk dan keluar. Aplikasi memakai HTML5, CSS native, PHP native dan MySQL melalui PDO.

## Instalasi di localhost

1. Gunakan XAMPP atau Laragon dengan PHP 8.1 atau lebih baru. Pastikan ekstensi **PDO MySQL (pdo_mysql)** dan **Fileinfo** aktif di `php.ini`.
2. Ekstrak ZIP. Letakkan folder project-web di C:\xampp\htdocs atau C:\laragon\www. Pastikan index.php berada langsung di dalam folder project-web.
3. Jalankan Apache dan MySQL. Buka [phpMyAdmin](http://localhost/phpmyadmin/), pilih tab **Import**, pilih `database.sql` dari folder proyek, lalu klik **Import/Go**. Skrip akan membuat database `ruang_stok`, tabel, akun demo, dan data contoh. Impor satu kali pada instalasi baru.
4. Jika menggunakan Laragon tanpa phpMyAdmin, buka Terminal Laragon, masuk ke folder proyek, lalu jalankan perintah berikut (pastikan perintah `mysql` tersedia di PATH).

       mysql -u root < database.sql

5. Periksa config/koneksi.php. Pengaturan awal memakai host 127.0.0.1, port 3306, pengguna root dan kata sandi kosong. Sesuaikan jika pengaturan komputer berbeda.
6. Buka [RuangStok](http://localhost/project-web/). Jika Apache memakai port 8080, buka `http://localhost:8080/project-web/`.
7. Pastikan folder `assets/uploads` dapat ditulisi oleh Apache/PHP agar foto barang bisa disimpan.

## Jika aplikasi menampilkan error

- Pastikan Apache dan MySQL sudah berjalan di XAMPP/Laragon.
- Impor `database.sql` ke phpMyAdmin sehingga database `ruang_stok` dan tabelnya terbentuk.
- Cocokkan host, port, username, dan password MySQL pada `config/koneksi.php`.
- Pastikan ekstensi `pdo_mysql` dan `fileinfo` aktif, lalu restart Apache setelah mengubah `php.ini`.
- Jika foto tidak bisa diunggah, pastikan `assets/uploads` dapat ditulisi oleh PHP dan batas unggahan di `php.ini` mencukupi.

## Akun demo admin

| Username | Kata sandi |
| --- | --- |
| admin | Ruang123! |

Akun admin mengelola data contoh. Setiap akun baru memiliki ruang inventaris kosong dan hak pengelolaan yang sama untuk datanya sendiri. Gunakan kredensial demo hanya di localhost.

## Alur presentasi

1. Masuk sebagai admin. Tunjukkan enam jenis barang, 51 unit, satu jenis menipis dan satu habis. Ringkasan mengikuti pencarian dan filter.
2. Buka Kategori, tambahkan **Praktikum**, lalu edit menjadi **Laboratorium**.
3. Di Barang, tambahkan **Adaptor USB** ke Laboratorium dengan stok awal 5, batas 2 dan foto JPG, PNG atau WebP maksimal 2 MB.
4. Cari **Adaptor**, filter Laboratorium lalu klik **± Stok**. Catat 3 unit keluar. Sisa 2 unit berstatus Menipis. Coba keluarkan 3 lagi untuk menunjukkan penolakan. Masukkan 4 unit sehingga saldo menjadi 6.
5. Edit nama atau foto. Coba hapus kategori saat masih terisi. Hapus barang uji melalui halaman konfirmasi, kemudian hapus kategori yang sudah kosong.
6. Keluar, daftar dengan username baru, lalu masuk untuk menunjukkan pemisahan inventaris.

## Cara kerja

- config/koneksi.php membuka sesi dan koneksi PDO, menyiapkan query dengan parameter, serta memeriksa token CSRF pada setiap POST. Token dibuat ulang setelah login dan ikut dihapus saat logout. Fungsi h() mengamankan teks keluaran dengan htmlspecialchars().
- auth/form.php membuat hash kata sandi dengan password_hash() dan memeriksa login dengan password_verify(). config/akses.php membatasi data melalui pemilik kategori.
- Relasi satu ke banyak berlaku dari pengguna ke kategori, kategori ke barang, serta barang ke mutasi. Nama barang harus unik dalam satu kategori.
- Saldo merupakan jumlah seluruh mutasi bertanda positif dan negatif. Stok nol berarti Habis. Stok positif sampai batas berarti Menipis. Sisanya Tersedia. pages/stok.php memakai transaksi dan FOR UPDATE saat memeriksa saldo. Waktu ditampilkan dalam WITA.
- Menghapus barang juga menghapus riwayatnya dan foto terkait. Kategori berisi barang dilindungi foreign key.
- config/foto.php memeriksa ukuran, ekstensi, MIME dan informasi gambar. Pastikan assets/uploads dapat ditulis. Jika unggah gagal, cek file_uploads, upload_max_filesize minimal 2M dan post_max_size minimal 8M di php.ini lalu mulai ulang Apache.
- assets/css/style.css mengatur Grid, Flexbox dan media queries. Pada layar kecil setiap baris tabel tampil sebagai kartu. Tidak ada framework CSS atau PHP yang digunakan.
