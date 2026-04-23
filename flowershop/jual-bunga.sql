CREATE DATABASE IF NOT EXISTS db_jual_bunga;
USE db_jual_bunga;

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  stok INT DEFAULT 0,
  gambar VARCHAR(255),
  deskripsi TEXT
);

CREATE TABLE pengguna (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE,
  telepon VARCHAR(20),
  alamat TEXT,
  password VARCHAR(255)
);

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pengguna_id INT NOT NULL,
  tgl_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
  status ENUM('baru','diproses','dikirim','selesai','batal') DEFAULT 'baru',
  total INT,
  alamat_kirim TEXT,
  FOREIGN KEY (pengguna_id) REFERENCES pengguna(id)
);

CREATE TABLE detail_pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL,
  produk_id INT NOT NULL,
  jumlah INT NOT NULL,
  harga_satuan INT NOT NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id),
  FOREIGN KEY (produk_id) REFERENCES produk(id)
);

INSERT INTO produk (nama, harga, stok, gambar, deskripsi) VALUES
('Bunga Teratai', 50000, 20, 'img/Bunga Teratai.jpg', 'Teratai segar 20 tangkai'),
('Bunga Lyly',   75000, 15, 'img/Bunga Lyly.jpg', 'Lyly impor 10 tangkai'),
('Bunga Tulip',  60000, 12, 'img/Bunga Tulip.jpg', 'Tulip wangi 5 tangkai');