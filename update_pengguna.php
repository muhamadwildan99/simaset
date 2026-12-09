<?php
require 'koneksi.php';
$aktif = 'pengguna';
$tambah = isset($mode) && $mode === 'tambah';
$judul = $tambah ? 'Tambah Pengguna' : 'Edit Pengguna';
$error = '';
$data = ['nama' => '', 'email' => ''];
$id = null;

if (!$tambah) {
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if (!$id) { flash('error', 'ID pengguna tidak valid.'); redirect('pengguna.php'); }
    $st = $conn->prepare("SELECT nama, email FROM pengguna WHERE id_pengguna = ?");
    $st->bind_param("i", $id);
    $st->execute();
    $data = $st->get_result()->fetch_assoc();
    if (!$data) { flash('error', 'Data pengguna tidak ditemukan.'); redirect('pengguna.php'); }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    cek_csrf();
    $data['nama']  = bersih($_POST['nama'] ?? '');
    $data['email'] = bersih($_POST['email'] ?? '');

    if ($data['nama'] === '' || $data['email'] === '') {
        $error = 'Nama dan Email wajib diisi.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        try {
            if ($tambah) {
                $st = $conn->prepare("INSERT INTO pengguna (nama, email) VALUES (?, ?)");
                $st->bind_param("ss", $data['nama'], $data['email']);
            } else {
                $st = $conn->prepare("UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
                $st->bind_param("ssi", $data['nama'], $data['email'], $id);
            }
            $st->execute();
            flash('success', $tambah ? 'Pengguna berhasil ditambahkan.' : 'Pengguna berhasil diperbarui.');
            redirect('pengguna.php');
        } catch (mysqli_sql_exception $ex) {
            $error = ($ex->getCode() == 1062) ? 'Email sudah terdaftar.' : 'Terjadi kesalahan saat menyimpan data.';
        }
    }
}
include 'header.php';
?>
<h4 class="fw-bold mb-3"><?= e($judul) ?></h4>
<div class="card shadow-sm border-0" style="max-width:600px"><div class="card-body">
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" maxlength="100" value="<?= e($data['nama']) ?>" required></div>
        <div class="mb-3"><label class="form-label">Email</label>
            <input type="text" name="email" class="form-control" maxlength="100" value="<?= e($data['email']) ?>" required></div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> <?= $tambah ? 'Simpan' : 'Update' ?></button>
        <a href="pengguna.php" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
<?php include 'footer.php'; ?>
