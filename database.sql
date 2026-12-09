DROP DATABASE IF EXISTS simaset;
CREATE DATABASE simaset;
USE simaset;

CREATE TABLE admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE pengguna (
  id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL
);

INSERT INTO pengguna (nama, email) VALUES
('Wawan', 'wawan@ipwija.ac.id'), ('Budi Santoso', 'budi@mail.com'),
('Siti Aminah', 'siti@mail.com'), ('Rudi Hartono', 'rudi@mail.com'),
('Dewi Lestari', 'dewi@mail.com'), ('Agus Salim', 'agus@mail.com'),
('Maya Putri', 'maya@mail.com');

INSERT INTO produk (nama_produk, harga, stok) VALUES
('Macbook Pro 1 Tb', 10000000, 5), ('Mouse Wireless', 150000, 40),
('Keyboard Mekanik', 450000, 12), ('Monitor 24 inch', 1800000, 3),
('Flashdisk 64GB', 85000, 100), ('Headset Gaming', 320000, 0),
('Webcam HD', 275000, 8), ('Printer Inkjet', 1250000, 2);
