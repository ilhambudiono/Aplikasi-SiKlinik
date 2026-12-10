<?php
$tahun = (int)($_GET['tahun'] ?? substr(acuan(), 0, 4));
if ($tahun < 2000 || $tahun > 2100) $tahun = (int)substr(acuan(), 0, 4);
$spes  = lap_biaya_spesialis();      // Soal 4h
$rutin = lap_pasien_rutin($tahun);   // Soal 4j
?>
<h3 class="mb-3">Laporan</h3>
<div class="card shadow-sm mb-4"><div class="card-header">Rata-rata Biaya per Spesialis <span class="badge bg-secondary">4h</span></div>
<table class="table mb-0"><thead><tr><th>Spesialis</th><th class="text-end">Jumlah Kunjungan</th><th class="text-end">Rata-rata Biaya</th></tr></thead><tbody>
<?php foreach ($spes as $r): ?><tr><td><?= e($r['spesialis']) ?></td><td class="text-end"><?= $r['jumlah_kunjungan'] ?></td><td class="text-end"><?= rupiah($r['rata_biaya']) ?></td></tr><?php endforeach; ?>
</tbody></table></div>

<div class="card shadow-sm"><div class="card-header d-flex justify-content-between align-items-center">
  <span>Pasien Rutin (&gt; <?= MIN_KUNJUNGAN_RUTIN ?> kunjungan/tahun) <span class="badge bg-secondary">4j</span></span>
  <form class="d-flex gap-2"><input type="hidden" name="p" value="laporan"><input type="number" name="tahun" value="<?= $tahun ?>" class="form-control form-control-sm" style="width:100px"><button class="btn btn-sm btn-primary">Tampilkan</button></form></div>
<table class="table mb-0"><thead><tr><th>ID</th><th>Nama</th><th class="text-end">Kunjungan <?= $tahun ?></th><th class="text-end">Total Biaya</th></tr></thead><tbody>
<?php foreach ($rutin as $r): ?><tr><td><?= e($r['id_pasien']) ?></td><td><a href="?p=pasien&id=<?= e($r['id_pasien']) ?>"><?= e($r['nama']) ?></a></td><td class="text-end"><?= $r['jumlah_kunjungan'] ?></td><td class="text-end"><?= rupiah($r['total_biaya']) ?></td></tr><?php endforeach;
if (!$rutin): ?><tr><td colspan="4" class="text-center text-muted">Tidak ada pasien rutin pada tahun ini.</td></tr><?php endif; ?>
</tbody></table></div>
