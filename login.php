<?php
$publik = true;
require 'koneksi.php';
$error = '';

// Buat akun admin default saat pertama kali (admin / admin123)
if ($conn->query("SELECT COUNT(*) FROM admin")->fetch_row()[0] == 0) {
    $u = 'admin'; $p = password_hash('admin123', PASSWORD_DEFAULT);
    $st = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $st->bind_param("ss", $u, $p);
    $st->execute();
}

if (!empty($_SESSION['admin'])) redirect();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = bersih($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = $conn->prepare("SELECT password FROM admin WHERE username = ?");
    $st->bind_param("s", $user);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    if ($row && password_verify($pass, $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $user;
        redirect();
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - SIMASET</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:linear-gradient(135deg,#1e293b,#3b82f6);min-height:100vh}</style>
</head><body class="d-flex align-items-center justify-content-center">
<div class="card shadow border-0 p-4" style="width:360px">
    <h4 class="text-center fw-bold mb-1">SIMASET</h4>
    <p class="text-center text-muted small mb-4">Sistem Manajemen Multi-Tabel</p>
    <form method="post">
        <div class="mb-3"><label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autofocus></div>
        <div class="mb-3"><label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-primary w-100">Masuk</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($error): ?><script>Swal.fire({icon:'error',title:'Login Gagal',text:<?= json_encode($error) ?>});</script><?php endif; ?>
</body></html>
