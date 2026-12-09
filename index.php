<?php
require 'koneksi.php';
$aktif = 'dash'; $judul = 'Dashboard';

$tot_user  = $conn->query("SELECT COUNT(*) FROM pengguna")->fetch_row()[0];
$tot_prod  = $conn->query("SELECT COUNT(*) FROM produk")->fetch_row()[0];
$tot_stok  = $conn->query("SELECT COALESCE(SUM(stok),0) FROM produk")->fetch_row()[0];
$nilai     = $conn->query("SELECT COALESCE(SUM(harga*stok),0) FROM produk")->fetch_row()[0];

$top = $conn->query("SELECT nama_produk, stok FROM produk ORDER BY stok DESC LIMIT 8");
$label = []; $isi = [];
while ($r = $top->fetch_assoc()) { $label[] = $r['nama_produk']; $isi[] = (int)$r['stok']; }

$menipis = $conn->query("SELECT nama_produk, stok FROM produk WHERE stok <= 5 ORDER BY stok ASC LIMIT 6");
$baru = $conn->query("SELECT nama, email FROM pengguna ORDER BY id_pengguna DESC LIMIT 5");

include 'header.php';
?>
<h4 class="fw-bold mb-4">Dashboard</h4>
<div class="row g-3 mb-4">
    <?php $cards = [
        ['Total Pengguna', $tot_user, 'bi-people', '#3b82f6'],
        ['Total Produk', $tot_prod, 'bi-bag', '#10b981'],
        ['Total Stok', $tot_stok, 'bi-boxes', '#f59e0b'],
        ['Nilai Inventori', rupiah($nilai), 'bi-cash-stack', '#ef4444'],
    ]; foreach ($cards as $c): ?>
    <div class="col-6 col-lg-3">
        <div class="card stat shadow-sm" style="border-left-color:<?= $c[3] ?>">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="text-muted small"><?= $c[0] ?></div><div class="fs-5 fw-bold"><?= e($c[1]) ?></div></div>
                <i class="bi <?= $c[2] ?> fs-2" style="color:<?= $c[3] ?>"></i>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0"><div class="card-body">
            <h6 class="fw-bold">Stok Produk Terbanyak</h6>
            <canvas id="grafik" height="140"></canvas>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 mb-3"><div class="card-body">
            <h6 class="fw-bold text-danger"><i class="bi bi-exclamation-triangle"></i> Stok Menipis (≤ 5)</h6>
            <?php if ($menipis->num_rows == 0): ?><p class="text-muted mb-0">Semua stok aman.</p>
            <?php else: while ($r = $menipis->fetch_assoc()): ?>
                <div class="d-flex justify-content-between border-bottom py-1">
                    <span><?= e($r['nama_produk']) ?></span>
                    <span class="badge <?= $r['stok']==0?'bg-danger':'bg-warning text-dark' ?>"><?= $r['stok']==0?'Habis':$r['stok'] ?></span>
                </div>
            <?php endwhile; endif; ?>
        </div></div>
        <div class="card shadow-sm border-0"><div class="card-body">
            <h6 class="fw-bold">Pengguna Terbaru</h6>
            <?php while ($r = $baru->fetch_assoc()): ?>
                <div class="border-bottom py-1"><?= e($r['nama']) ?> <small class="text-muted">- <?= e($r['email']) ?></small></div>
            <?php endwhile; ?>
        </div></div>
    </div>
</div>
<?php
$extra_js = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>new Chart(document.getElementById("grafik"),{type:"bar",data:{labels:' . json_encode($label) . ',datasets:[{label:"Stok",data:' . json_encode($isi) . ',backgroundColor:"#3b82f6",borderRadius:6}]},options:{plugins:{legend:{display:false}}}});</script>';
include 'footer.php';
