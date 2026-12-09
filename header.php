<?php $aktif = $aktif ?? ''; $judul = $judul ?? 'SIMASET'; ?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - SIMASET</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{background:#f1f5f9}
.sidebar{width:230px;min-height:100vh;background:#1e293b;position:fixed;top:0;left:0}
.sidebar a{color:#cbd5e1;text-decoration:none;display:block;padding:11px 20px}
.sidebar a:hover,.sidebar a.active{background:#334155;color:#fff}
.main{margin-left:230px;padding:24px}
.stat{border:0;border-left:5px solid;border-radius:10px}
@media(max-width:768px){.sidebar{position:static;width:100%;min-height:0}.main{margin-left:0}}
</style></head><body>
<div class="sidebar">
    <div class="text-white fs-5 fw-bold p-3 border-bottom border-secondary"><i class="bi bi-box-seam"></i> SIMASET</div>
    <a href="index.php" class="<?= $aktif=='dash'?'active':'' ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="pengguna.php" class="<?= $aktif=='pengguna'?'active':'' ?>"><i class="bi bi-people me-2"></i>Pengguna</a>
    <a href="produk.php" class="<?= $aktif=='produk'?'active':'' ?>"><i class="bi bi-bag me-2"></i>Produk</a>
    <a href="logout.php"><i class="bi bi-box-arrow-left me-2"></i>Logout (<?= e($_SESSION['admin']) ?>)</a>
</div>
<div class="main">
