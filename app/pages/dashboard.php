<?php
$bulan = $_GET['bulan'] ?? (MODE_DEMO ? BULAN_DEFAULT : date('Y-m'));
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) $bulan = MODE_DEMO ? BULAN_DEFAULT : date('Y-m');
[$y, $m] = array_map('intval', explode('-', $bulan));

$kartu    = dash_kartu($y, $m);
$kinerja  = dash_kinerja($y, $m);    // Soal 4c
$gender   = dash_gender();           // Soal 4f
$diagnosa = dash_diagnosa();         // Soal 4g
$dokterNol = dash_dokter_nol();      // Soal 4i

$L = 0; $P = 0;
foreach ($gender as $g) { if ($g['jenis_kelamin'] === 'L') $L = (int)$g['jumlah']; else $P = (int)$g['jumlah']; }
$tot = max(1, $L + $P);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Dashboard Klinik <small class="text-muted"><?= e(bulan_id($bulan)) ?></small></h3>
  <form class="d-flex gap-2"><input type="hidden" name="p" value="dashboard">
    <input type="month" name="bulan" value="<?= e($bulan) ?>" class="form-control form-control-sm">
    <button class="btn btn-sm btn-primary">Terapkan</button></form>
</div>

<div class="row g-3 mb-4">
  <?php foreach ([['Pasien Terdaftar', $kartu['pasien'], ''], ['Dokter', $kartu['dokter'], ''],
                  ['Kunjungan ' . bulan_pendek($bulan), $kartu['bulan']['n'], ''],
                  ['Pendapatan ' . bulan_pendek($bulan), rupiah_jt($kartu['bulan']['total']), rupiah($kartu['bulan']['total'])]] as [$lbl, $val, $ket]): ?>
  <div class="col-md-3"><div class="card shadow-sm"><div class="card-body">
    <div class="text-muted small"><?= e($lbl) ?></div><div class="fs-4 fw-bold"><?= e($val) ?></div>
    <?php if ($ket): ?><div class="text-muted small"><?= e($ket) ?></div><?php endif; ?></div></div></div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-lg-7"><div class="card shadow-sm"><div class="card-header">Kinerja Dokter – <?= e(bulan_id($bulan)) ?> <span class="badge bg-secondary">4c</span></div>
    <table class="table mb-0"><thead><tr><th>Dokter</th><th class="text-end">Kunjungan</th><th class="text-end">Pendapatan</th></tr></thead><tbody>
    <?php foreach ($kinerja as $r): ?>
      <tr><td><?= e($r['nama_dokter']) ?></td><td class="text-end"><?= $r['jumlah_kunjungan'] ?></td><td class="text-end"><?= rupiah($r['pendapatan']) ?></td></tr>
    <?php endforeach; if (!$kinerja): ?><tr><td colspan="3" class="text-center text-muted">Tidak ada kunjungan pada bulan ini.</td></tr><?php endif; ?>
    </tbody></table></div></div>

  <div class="col-lg-5"><div class="card shadow-sm"><div class="card-header">Komposisi Pasien <span class="badge bg-secondary">4f</span></div>
    <div class="card-body"><div style="max-width:220px;margin:auto"><canvas id="chGender"></canvas></div>
    <p class="text-center mt-2 mb-0 small">Laki-laki: <?= $L ?> (<?= round($L / $tot * 100) ?>%) · Perempuan: <?= $P ?> (<?= round($P / $tot * 100) ?>%)</p></div></div></div>

  <div class="col-lg-7"><div class="card shadow-sm"><div class="card-header">5 Diagnosa Terbanyak <span class="badge bg-secondary">4g</span></div>
    <ul class="list-group list-group-flush">
    <?php foreach ($diagnosa as $d): ?><li class="list-group-item d-flex justify-content-between"><?= e($d['diagnosa']) ?><span class="badge bg-primary"><?= $d['jumlah'] ?></span></li><?php endforeach; ?>
    </ul></div></div>

  <div class="col-lg-5"><div class="card shadow-sm"><div class="card-header">Dokter Belum Menangani Pasien <span class="badge bg-secondary">4i</span></div>
    <ul class="list-group list-group-flush">
    <?php foreach ($dokterNol as $d): ?><li class="list-group-item"><?= e($d['nama_dokter']) ?><br><small class="text-muted">Spesialis: <?= e($d['spesialis']) ?> · 0 kunjungan</small></li><?php endforeach;
    if (!$dokterNol): ?><li class="list-group-item text-muted">Semua dokter sudah pernah menangani pasien.</li><?php endif; ?>
    </ul></div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chGender'), {type:'doughnut',
  data:{labels:['Laki-laki','Perempuan'],datasets:[{data:[<?= $L ?>,<?= $P ?>],backgroundColor:['#0d6efd','#d63384']}]}});
</script>
