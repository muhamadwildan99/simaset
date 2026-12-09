<?php
require 'koneksi.php';
$aktif = 'pengguna'; $judul = 'Pengguna';

$q = bersih($_GET['q'] ?? '');
$like = "%$q%";
$per = 5;
$page = max(1, (int)($_GET['page'] ?? 1));

$st = $conn->prepare("SELECT COUNT(*) FROM pengguna WHERE nama LIKE ? OR email LIKE ?");
$st->bind_param("ss", $like, $like);
$st->execute();
$total = $st->get_result()->fetch_row()[0];
$pages = max(1, (int)ceil($total / $per));
$page = min($page, $pages);
$off = ($page - 1) * $per;

$st = $conn->prepare("SELECT id_pengguna, nama, email FROM pengguna WHERE nama LIKE ? OR email LIKE ? ORDER BY id_pengguna DESC LIMIT ? OFFSET ?");
$st->bind_param("ssii", $like, $like, $per, $off);
$st->execute();
$data = $st->get_result();

include 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="fw-bold mb-0">Data Pengguna</h4>
    <div>
        <a href="export.php?table=pengguna" class="btn btn-success btn-sm"><i class="bi bi-download"></i> Export CSV</a>
        <a href="tambah_pengguna.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form class="row g-2 mb-3" method="get">
            <div class="col-md-5"><input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari nama / email..."></div>
            <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
            <?php if ($q): ?><a href="pengguna.php" class="btn btn-outline-secondary">Reset</a><?php endif; ?></div>
        </form>
        <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark"><tr><th>No</th><th>Nama</th><th>Email</th><th style="width:160px">Aksi</th></tr></thead>
            <tbody>
            <?php if ($data->num_rows == 0): ?>
                <tr><td colspan="4" class="text-center text-muted">Tidak ada data...</td></tr>
            <?php else: $no = $off + 1; while ($r = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['email']) ?></td>
                    <td>
                        <form method="post" action="delete.php" class="d-inline">
                            <a href="update_pengguna.php?id=<?= $r['id_pengguna'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                            <?= csrf_field() ?>
                            <input type="hidden" name="table" value="pengguna">
                            <input type="hidden" name="id" value="<?= $r['id_pengguna'] ?>">
                            <button class="btn btn-danger btn-sm btn-hapus" data-nama="<?= e($r['nama']) ?>"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table></div>
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Total <?= $total ?> data</small>
            <?= paging($page, $pages, ['q' => $q]) ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
