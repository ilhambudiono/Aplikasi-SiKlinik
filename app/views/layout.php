<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>SiKlinik</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/app.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary no-print">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="?p=dashboard">🏥 SiKlinik</a>
    <span class="navbar-text text-white small">
      Tanggal acuan: <?= tgl(acuan()) ?><?= MODE_DEMO ? ' (mode demo)' : '' ?>
    </span>
  </div>
</nav>
<div class="container-fluid">
<div class="row">
  <aside class="col-md-2 sidebar p-3 no-print">
    <ul class="nav flex-column gap-1">
    <?php foreach (['dashboard'=>'Dashboard','pasien'=>'Pasien','dokter'=>'Dokter','kunjungan'=>'Kunjungan','laporan'=>'Laporan'] as $k => $v): ?>
      <li class="nav-item"><a class="nav-link <?= $p === $k ? 'active' : '' ?>" href="?p=<?= $k ?>"><?= $v ?></a></li>
    <?php endforeach; ?>
    </ul>
  </aside>
  <main class="col-md-10 p-4">
    <?php if (!empty($_SESSION['flash'])): [$t, $m] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
      <div class="alert alert-<?= e($t) ?> alert-dismissible fade show no-print"><?= e($m) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?= $content ?>
  </main>
</div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Konfirmasi</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body" id="modalMsg"></div>
  <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger" id="modalOk">Ya, Hapus</button></div>
</div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/app.js"></script>
</body></html>
