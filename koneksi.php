<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli("localhost", "root", "", "simaset");
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Koneksi database gagal. Pastikan MySQL aktif dan database 'simaset' sudah diimport.");
}

function bersih($s) { return trim(strip_tags($s ?? '')); }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function flash($tipe, $pesan) { $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan]; }
function redirect($url = "index.php") { header("Location: $url"); exit; }

// CSRF
function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function cek_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        flash('error', 'Token keamanan tidak valid. Silakan ulangi.');
        redirect();
    }
}

// Pagination Bootstrap
function paging($page, $pages, $extra = []) {
    if ($pages <= 1) return '';
    $h = '<nav><ul class="pagination pagination-sm justify-content-center mb-0">';
    for ($i = 1; $i <= $pages; $i++) {
        $qs = http_build_query($extra + ['page' => $i]);
        $h .= '<li class="page-item ' . ($i == $page ? 'active' : '') . '"><a class="page-link" href="?' . $qs . '">' . $i . '</a></li>';
    }
    return $h . '</ul></nav>';
}

// Wajib login kecuali halaman publik
if (empty($publik) && empty($_SESSION['admin'])) redirect('login.php');
