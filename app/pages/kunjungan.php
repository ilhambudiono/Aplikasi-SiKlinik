<?php
$a = $_GET['a'] ?? 'index';

function kunjungan_validasi(array $in): array {
    $d = ['id_pasien' => $in['id_pasien'] ?? '', 'id_dokter' => $in['id_dokter'] ?? '', 'tgl_kunjungan' => $in['tgl_kunjungan'] ?? '',
          'diagnosa' => trim($in['diagnosa'] ?? ''), 'biaya' => $in['biaya'] ?? ''];
    $err = [];
    if (!pasien_find($d['id_pasien'])) $err[] = 'Pasien wajib dipilih.';
    if (!dokter_find($d['id_dokter'])) $err[] = 'Dokter wajib dipilih.';
    $dt = DateTime::createFromFormat('Y-m-d', $d['tgl_kunjungan']);
    if (!$dt || $dt->format('Y-m-d') !== $d['tgl_kunjungan']) $err[] = 'Tanggal kunjungan tidak valid.';
    elseif ($d['tgl_kunjungan'] > acuan()) $err[] = 'Tanggal kunjungan tidak boleh melewati tanggal acuan (' . tgl(acuan()) . ').';
    if ($d['diagnosa'] === '' || mb_strlen($d['diagnosa']) > 100) $err[] = 'Diagnosa wajib diisi (maks. 100 karakter).';
    if (!ctype_digit((string)$d['biaya']) || (int)$d['biaya'] <= 0) $err[] = 'Biaya harus berupa bilangan bulat lebih dari 0.';
    return [$d, $err];
}

// ---- Cetak bukti kunjungan ----
if ($a === 'bukti') {
    $k = kunjungan_find($_GET['id'] ?? '');
    if (!$k) { flash('danger', 'Kunjungan tidak ditemukan.'); redirect('?p=kunjungan'); }
    ?>
    <div class="card mx-auto" style="max-width:520px"><div class="card-body">
      <h4 class="text-center">Bukti Kunjungan – SiKlinik</h4><hr>
      <table class="table table-sm table-borderless mb-0">
        <tr><td>No. Kunjungan</td><td>: <?= e($k['id_kunjungan']) ?></td></tr>
        <tr><td>Tanggal</td><td>: <?= tgl($k['tgl_kunjungan']) ?></td></tr>
        <tr><td>Pasien</td><td>: <?= e($k['nama']) ?> (<?= e($k['id_pasien']) ?>)</td></tr>
        <tr><td>Dokter</td><td>: <?= e($k['nama_dokter']) ?> (<?= e($k['spesialis']) ?>)</td></tr>
        <tr><td>Diagnosa</td><td>: <?= e($k['diagnosa']) ?></td></tr>
        <tr><td>Biaya</td><td>: <strong><?= rupiah($k['biaya']) ?></strong></td></tr>
      </table></div></div>
    <div class="text-center mt-3 no-print"><button class="btn btn-primary" onclick="window.print()">Cetak</button>
      <a href="?p=kunjungan" class="btn btn-secondary">Kembali</a></div>
    <?php return;
}

// ---- Riwayat koreksi (log) ----
if ($a === 'log') {
    $logs = kunjungan_log_list($_GET['id'] ?? null);
    ?>
    <h3 class="mb-3">Riwayat Koreksi Kunjungan</h3>
    <table class="table table-sm align-middle"><thead><tr><th>Waktu</th><th>Kunjungan</th><th>Pasien</th><th>Sebelum</th><th>Sesudah</th></tr></thead><tbody>
    <?php foreach ($logs as $l): ?><tr><td><?= e($l['waktu']) ?></td><td><?= e($l['id_kunjungan']) ?></td><td><?= e($l['nama']) ?></td>
      <td><?= tgl($l['tgl_lama']) ?> · <?= e($l['dokter_lama']) ?> · <?= e($l['diagnosa_lama']) ?> · <?= rupiah($l['biaya_lama']) ?></td>
      <td><?= tgl($l['tgl_baru']) ?> · <?= e($l['dokter_baru']) ?> · <?= e($l['diagnosa_baru']) ?> · <?= rupiah($l['biaya_baru']) ?></td></tr>
    <?php endforeach; if (!$logs): ?><tr><td colspan="5" class="text-center text-muted">Belum ada koreksi.</td></tr><?php endif; ?></tbody></table>
    <a href="?p=kunjungan" class="btn btn-secondary no-print">Kembali</a>
    <?php return;
}

// ---- Registrasi / koreksi ----
if (in_array($a, ['tambah', 'ubah'], true)) {
    $id = $a === 'ubah' ? ($_GET['id'] ?? '') : null;
    $row = $id ? kunjungan_find($id)
               : ['id_pasien' => $_GET['id_pasien'] ?? '', 'id_dokter' => '', 'tgl_kunjungan' => acuan(), 'diagnosa' => '', 'biaya' => ''];
    if (!$row) { flash('danger', 'Kunjungan tidak ditemukan.'); redirect('?p=kunjungan'); }
    $err = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($id) $_POST['id_pasien'] = $row['id_pasien'];       // pasien tidak dapat diganti saat koreksi
        [$d, $err] = kunjungan_validasi($_POST);
        $row = array_merge($row, $d);
        if (!$err) {
            try {
                if ($id) { kunjungan_koreksi($id, $d); $nid = $id; flash('success', 'Kunjungan dikoreksi dan dicatat di log.'); }
                else { $nid = kunjungan_tambah($d); flash('success', 'Kunjungan berhasil dicatat.'); }
                redirect('?p=kunjungan&a=bukti&id=' . $nid);
            } catch (PDOException $ex) { $err[] = 'Gagal menyimpan: data pasien/dokter tidak valid.'; }
        }
    }
    $pasienAll = pasien_semua();
    ?>
    <h3><?= $id ? 'Koreksi Kunjungan ' . e($id) : 'Registrasi Kunjungan' ?></h3>
    <?php foreach ($err as $x): ?><div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
    <form method="post" class="card card-body shadow-sm" style="max-width:640px"><?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Pasien</label>
        <?php if (!$id): ?><input type="search" class="form-control form-control-sm mb-1" placeholder="Cari berdasarkan ID atau nama..." data-filter-select="#selPasien"><?php endif; ?>
        <select name="id_pasien" id="selPasien" class="form-select" <?= $id ? 'disabled' : 'required' ?>><option value="">Pilih pasien</option>
        <?php foreach ($pasienAll as $p): ?><option value="<?= e($p['id_pasien']) ?>" <?= $row['id_pasien'] === $p['id_pasien'] ? 'selected' : '' ?>><?= e($p['id_pasien'] . ' – ' . $p['nama']) ?></option><?php endforeach; ?></select>
        <?php if (!$id): ?><div class="form-text">Pasien baru? <a href="?p=pasien&a=tambah">Daftarkan dulu</a>.</div><?php endif; ?></div>
      <div class="mb-3"><label class="form-label">Dokter</label>
        <select class="form-select form-select-sm mb-1" id="selSpes" data-filter-spesialis="#selDokter"><option value="">Semua spesialis</option>
          <?php foreach (spesialis_list() as $s): ?><option><?= e($s['spesialis']) ?></option><?php endforeach; ?></select>
        <select name="id_dokter" id="selDokter" class="form-select" required><option value="">Pilih dokter</option>
        <?php foreach (dokter_all() as $d): ?><option value="<?= e($d['id_dokter']) ?>" data-spes="<?= e($d['spesialis']) ?>" <?= $row['id_dokter'] === $d['id_dokter'] ? 'selected' : '' ?>><?= e($d['nama_dokter'] . ' (' . $d['spesialis'] . ')') ?></option><?php endforeach; ?></select></div>
      <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Tanggal Kunjungan</label><input type="date" name="tgl_kunjungan" max="<?= acuan() ?>" class="form-control" value="<?= e($row['tgl_kunjungan']) ?>" required></div>
      <div class="col-md-6 mb-3"><label class="form-label">Biaya (Rp)</label><input type="number" min="1" name="biaya" class="form-control" value="<?= e($row['biaya']) ?>" required></div></div>
      <div class="mb-3"><label class="form-label">Diagnosa</label><input name="diagnosa" class="form-control" value="<?= e($row['diagnosa']) ?>" required></div>
      <div><button class="btn btn-primary">Simpan</button> <a href="?p=kunjungan" class="btn btn-secondary">Batal</a></div>
    </form>
    <?php return;
}

// ---- Daftar ----
$bulan = $_GET['bulan'] ?? ''; if ($bulan !== '' && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) $bulan = '';
$qs = trim($_GET['q'] ?? ''); $page = max(1, (int)($_GET['page'] ?? 1));
[$rows, $total] = kunjungan_list($bulan, $qs, $page);
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Kunjungan</h3><div><a href="?p=kunjungan&a=log" class="btn btn-outline-secondary">Riwayat Koreksi</a> <a href="?p=kunjungan&a=tambah" class="btn btn-primary">+ Registrasi Kunjungan</a></div></div>
<form class="row g-2 mb-3"><input type="hidden" name="p" value="kunjungan">
  <div class="col-md-5"><input name="q" class="form-control" placeholder="Cari pasien / dokter / diagnosa..." value="<?= e($qs) ?>"></div>
  <div class="col-md-3"><input type="month" name="bulan" class="form-control" value="<?= e($bulan) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-primary">Terapkan</button></div></form>
<table class="table table-hover align-middle"><thead><tr><th>No</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Diagnosa</th><th class="text-end">Biaya</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
  <tr><td><?= e($r['id_kunjungan']) ?></td><td><?= tgl($r['tgl_kunjungan']) ?></td><td><a href="?p=pasien&id=<?= e($r['id_pasien']) ?>"><?= e($r['nama']) ?></a></td>
  <td><?= e($r['nama_dokter']) ?></td><td><?= e($r['diagnosa']) ?></td><td class="text-end"><?= rupiah($r['biaya']) ?></td>
  <td><a class="btn btn-sm btn-outline-primary" href="?p=kunjungan&a=bukti&id=<?= e($r['id_kunjungan']) ?>">Bukti</a>
      <a class="btn btn-sm btn-outline-secondary" href="?p=kunjungan&a=ubah&id=<?= e($r['id_kunjungan']) ?>">Koreksi</a></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr><?php endif; ?>
</tbody></table>
<div class="d-flex justify-content-between"><small class="text-muted"><?= $total ?> kunjungan · data kunjungan tidak dapat dihapus, hanya dikoreksi</small>
  <?= pagination($total, $page, ['p' => 'kunjungan', 'q' => $qs, 'bulan' => $bulan]) ?></div>
