<?php
require 'koneksi.php';
$aktif = 'produk'; $judul = 'Produk';

$urutan = [
    'terbaru'    => ['Terbaru', 'id_produk DESC'],
    'harga_asc'  => ['Harga Termurah', 'harga ASC'],
    'harga_desc' => ['Harga Termahal', 'harga DESC'],
    'stok_asc'   => ['Stok Tersedikit', 'stok ASC'],
    'stok_desc'  => ['Stok Terbanyak', 'stok DESC'],
];
$q = bersih($_GET['q'] ?? '');
$u = $_GET['urut'] ?? 'terbaru';
if (!isset($urutan[$u])) $u = 'terbaru';
$orderBy = $urutan[$u][1]; // dari whitelist
$like = "%$q%";
$per = 5;
$page = max(1, (int)($_GET['page'] ?? 1));

$st = $conn->prepare("SELECT COUNT(*) FROM produk WHERE nama_produk LIKE ?");
$st->bind_param("s", $like);
$st->execute();
$total = $st->get_result()->fetch_row()[0];
$pages = max(1, (int)ceil($total / $per));
$page = min($page, $pages);
$off = ($page - 1) * $per;

$st = $conn->prepare("SELECT id_produk, nama_produk, harga, stok FROM produk WHERE nama_produk LIKE ? ORDER BY $orderBy LIMIT ? OFFSET ?");
$st->bind_param("sii", $like, $per, $off);
$st->execute();
$data = $st->get_result();

include 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="fw-bold mb-0">Data Produk</h4>
    <div>
        <a href="export.php?table=produk" class="btn btn-success btn-sm"><i class="bi bi-download"></i> Export CSV</a>
        <a href="tambah_produk.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form class="row g-2 mb-3" method="get">
            <div class="col-md-5"><input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari nama produk..."></div>
            <div class="col-md-3">
                <select name="urut" class="form-select">
                    <?php foreach ($urutan as $k => $v): ?>
                        <option value="<?= $k ?>" <?= $u==$k?'selected':'' ?>><?= $v[0] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Terapkan</button>
            <?php if ($q || $u != 'terbaru'): ?><a href="produk.php" class="btn btn-outline-secondary">Reset</a><?php endif; ?></div>
        </form>
        <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark"><tr><th>No</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Status</th><th style="width:160px">Aksi</th></tr></thead>
            <tbody>
            <?php if ($data->num_rows == 0): ?>
                <tr><td colspan="6" class="text-center text-muted">Tidak ada data...</td></tr>
            <?php else: $no = $off + 1; while ($r = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td><td><?= e($r['nama_produk']) ?></td>
                    <td><?= rupiah($r['harga']) ?></td><td><?= (int)$r['stok'] ?></td>
                    <td>
                        <?php if ($r['stok'] == 0): ?><span class="badge bg-danger">Habis</span>
                        <?php elseif ($r['stok'] <= 5): ?><span class="badge bg-warning text-dark">Menipis</span>
                        <?php else: ?><span class="badge bg-success">Tersedia</span><?php endif; ?>
                    </td>
                    <td>
                        <form method="post" action="delete.php" class="d-inline">
                            <a href="update_produk.php?id=<?= $r['id_produk'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                            <?= csrf_field() ?>
                            <input type="hidden" name="table" value="produk">
                            <input type="hidden" name="id" value="<?= $r['id_produk'] ?>">
                            <button class="btn btn-danger btn-sm btn-hapus" data-nama="<?= e($r['nama_produk']) ?>"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table></div>
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Total <?= $total ?> data</small>
            <?= paging($page, $pages, ['q' => $q, 'urut' => $u]) ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
