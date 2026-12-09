<?php
require 'koneksi.php';
$aktif = 'produk';
$tambah = isset($mode) && $mode === 'tambah';
$judul = $tambah ? 'Tambah Produk' : 'Edit Produk';
$error = '';
$data = ['nama_produk' => '', 'harga' => '', 'stok' => ''];
$id = null;

if (!$tambah) {
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if (!$id) { flash('error', 'ID produk tidak valid.'); redirect('produk.php'); }
    $st = $conn->prepare("SELECT nama_produk, harga, stok FROM produk WHERE id_produk = ?");
    $st->bind_param("i", $id);
    $st->execute();
    $data = $st->get_result()->fetch_assoc();
    if (!$data) { flash('error', 'Data produk tidak ditemukan.'); redirect('produk.php'); }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    cek_csrf();
    $data['nama_produk'] = bersih($_POST['nama_produk'] ?? '');
    $data['harga'] = bersih($_POST['harga'] ?? '');
    $data['stok']  = bersih($_POST['stok'] ?? '');
    $h = filter_var($data['harga'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    $s = filter_var($data['stok'],  FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if ($data['nama_produk'] === '' || $data['harga'] === '' || $data['stok'] === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif ($h === false) {
        $error = 'Harga harus berupa angka dan tidak boleh negatif.';
    } elseif ($s === false) {
        $error = 'Stok harus berupa angka dan tidak boleh negatif (minimal 0).';
    } else {
        try {
            if ($tambah) {
                $st = $conn->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
                $st->bind_param("sii", $data['nama_produk'], $h, $s);
            } else {
                $st = $conn->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
                $st->bind_param("siii", $data['nama_produk'], $h, $s, $id);
            }
            $st->execute();
            flash('success', $tambah ? 'Produk berhasil ditambahkan.' : 'Produk berhasil diperbarui.');
            redirect('produk.php');
        } catch (mysqli_sql_exception $ex) {
            $error = 'Terjadi kesalahan saat menyimpan data.';
        }
    }
}
include 'header.php';
?>
<h4 class="fw-bold mb-3"><?= e($judul) ?></h4>
<div class="card shadow-sm border-0" style="max-width:600px"><div class="card-body">
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" maxlength="100" value="<?= e($data['nama_produk']) ?>" required></div>
        <div class="mb-3"><label class="form-label">Harga (Rp)</label>
            <input type="text" name="harga" class="form-control" value="<?= e($data['harga']) ?>" required></div>
        <div class="mb-3"><label class="form-label">Stok</label>
            <input type="text" name="stok" class="form-control" value="<?= e($data['stok']) ?>" required></div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> <?= $tambah ? 'Simpan' : 'Update' ?></button>
        <a href="produk.php" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
<?php include 'footer.php'; ?>
