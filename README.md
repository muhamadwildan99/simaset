# SIMASET - Sistem Manajemen Multi-Tabel Sederhana

Aplikasi web untuk mengelola data **Pengguna** dan **Produk** melalui operasi CRUD (Create, Read, Update, Delete) yang aman dan interaktif.

## Teknologi
- PHP Native (backend)
- MySQL / MariaDB (database)
- HTML5, CSS3, JavaScript
- Bootstrap 5 (antarmuka responsif)
- SweetAlert2 (notifikasi dan konfirmasi hapus)
- Chart.js (grafik dashboard)

## Fitur
- Login admin (password di-hash) dan logout
- Dashboard: statistik, grafik stok, stok menipis
- CRUD data Pengguna dan Produk
- Pencarian, pagination, dan sorting
- Validasi dan sanitasi input
- Prepared statements (anti SQL Injection) dan proteksi CSRF
- Export data ke CSV

## Cara Menjalankan
1. Install [XAMPP](https://www.apachefriends.org/) lalu jalankan **Apache** dan **MySQL**.
2. Download atau clone repository ini ke folder `C:\xampp\htdocs\simaset`.
3. Buka `http://localhost/phpmyadmin`, lalu **Import** file `database.sql`.
4. Buka `http://localhost/simaset/` di browser.

## Akun Login
- Username: `admin`
- Password: `admin123`

## Struktur File
| File | Fungsi |
|---|---|
| `index.php` | Dashboard |
| `pengguna.php`, `produk.php` | Daftar data (cari, urut, halaman) |
| `tambah_*.php`, `update_*.php` | Form tambah dan ubah data |
| `delete.php` | Hapus data (POST + CSRF) |
| `export.php` | Export CSV |
| `login.php`, `logout.php` | Autentikasi |
| `koneksi.php` | Koneksi database dan fungsi bantu |
| `database.sql` | Struktur dan data contoh database |

## Metode Pengembangan
Model Waterfall: Requirements, Design (Use Case, Flowchart, Activity Diagram), Implementation, Testing (Black Box).
