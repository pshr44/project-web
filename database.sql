CREATE DATABASE IF NOT EXISTS ruang_stok CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ruang_stok;

CREATE TABLE pengguna (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(32) UNIQUE NOT NULL,
 sandi VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kategori (
 id INT AUTO_INCREMENT PRIMARY KEY,
 pemilik INT NOT NULL,
 nama VARCHAR(60) NOT NULL,
 UNIQUE (pemilik,nama),
 FOREIGN KEY (pemilik) REFERENCES pengguna(id)
) ENGINE=InnoDB;

CREATE TABLE barang (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kategori_id INT NOT NULL,
 nama VARCHAR(100) NOT NULL,
 batas INT UNSIGNED NOT NULL DEFAULT 3,
 foto VARCHAR(60),
 UNIQUE (kategori_id,nama),
 FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Masuk bernilai positif, keluar bernilai negatif.
CREATE TABLE mutasi (
 id INT AUTO_INCREMENT PRIMARY KEY,
 barang_id INT NOT NULL,
 jumlah INT NOT NULL,
 catatan VARCHAR(150) NOT NULL DEFAULT '',
 waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO pengguna VALUES (1,'admin','$2y$12$Gk3a1IRQzQmPBVWQzMhY/eKO2LAYp.Z/0vxWe7CqGT.wRggV2wQRS');
INSERT INTO kategori VALUES (1,1,'Elektronik'),(2,1,'Alat tulis'),(3,1,'Perlengkapan');
INSERT INTO barang VALUES
(1,1,'Proyektor mini',2,NULL),(2,1,'Kabel HDMI',3,NULL),
(3,2,'Spidol hitam',5,NULL),(4,3,'Papan klip',3,NULL),
(5,2,'Buku catatan A5',5,NULL),(6,1,'Mouse nirkabel',3,NULL);
INSERT INTO mutasi (barang_id,jumlah,catatan) VALUES
(1,4,'Stok awal'),(2,3,'Stok awal'),(3,24,'Stok awal'),(4,6,'Stok awal'),
(5,16,'Stok awal'),(6,8,'Stok awal'),(4,-6,'Kegiatan kelas'),(3,-4,'Ruang rapat');
