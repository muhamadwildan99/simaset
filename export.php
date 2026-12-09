<?php
require 'koneksi.php';
$table = $_GET['table'] ?? '';
if (!in_array($table, ['pengguna', 'produk'], true)) {
    flash('error', 'Tabel tidak valid.');
    redirect();
}
$sql = $table === 'pengguna'
    ? "SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna"
    : "SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk";
$st = $conn->prepare($sql);
$st->execute();
$res = $st->get_result();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $table . '_' . date('Ymd') . '.csv"');
echo "\xEF\xBB\xBF";
$out = fopen('php://output', 'w');
$first = true;
while ($row = $res->fetch_assoc()) {
    if ($first) { fputcsv($out, array_keys($row)); $first = false; }
    fputcsv($out, $row);
}
fclose($out);
