<?php
require 'koneksi.php';

$table = $_POST['table'] ?? '';
$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$id || !in_array($table, ['pengguna', 'produk'], true)) {
    flash('error', 'Permintaan tidak valid. Parameter id atau table tidak ada.');
    redirect();
}
cek_csrf();

$back = $table . '.php';
$sql = $table === 'pengguna'
    ? "DELETE FROM pengguna WHERE id_pengguna = ?"
    : "DELETE FROM produk WHERE id_produk = ?";

try {
    $st = $conn->prepare($sql);
    $st->bind_param("i", $id);
    $st->execute();
    flash($st->affected_rows > 0 ? 'success' : 'error', $st->affected_rows > 0 ? 'Data berhasil dihapus.' : 'Data tidak ditemukan.');
} catch (mysqli_sql_exception $ex) {
    flash('error', 'Terjadi kesalahan saat menghapus data.');
}
redirect($back);
