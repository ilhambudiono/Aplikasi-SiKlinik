<?php
session_start();
require __DIR__ . '/../config/config.php';
foreach (['lib', 'models'] as $dir) foreach (glob(__DIR__ . "/../app/$dir/*.php") as $f) require $f;

// Tanpa login: aplikasi langsung membuka Dashboard.
$halaman = ['dashboard', 'pasien', 'dokter', 'kunjungan', 'laporan'];
$p = $_GET['p'] ?? 'dashboard';
if (!in_array($p, $halaman, true)) $p = 'dashboard';
if ($_SERVER['REQUEST_METHOD'] === 'POST') csrf_check();

try {
    ob_start();
    require __DIR__ . "/../app/pages/$p.php";
    $content = ob_get_clean();
} catch (PDOException $ex) {
    ob_end_clean();
    $content = '<div class="alert alert-danger">Galat basis data. Periksa koneksi/konfigurasi.'
             . (DEBUG ? '<br><small>' . e($ex->getMessage()) . '</small>' : '') . '</div>';
}
require __DIR__ . '/../app/views/layout.php';
