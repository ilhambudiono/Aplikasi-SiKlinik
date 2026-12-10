<?php
$a = $_GET['a'] ?? 'index';

function pasien_validasi(array $in): array {
    $err = [];
    $d = ['nama' => trim($in['nama'] ?? ''), 'tgl_lahir' => $in['tgl_lahir'] ?? '',
          'jenis_kelamin' => $in['jenis_kelamin'] ?? '', 'alamat' => trim($in['alamat'] ?? '')];
    if ($d['nama'] === '' || mb_strlen($d['nama']) > 100) $err[] = 'Nama wajib diisi (maks. 100 karakter).';
    $dt = DateTime::createFromFormat('Y-m-d', $d['tgl_lahir']);
    if (!$dt || $dt->format('Y-m-d') !== $d['tgl_lahir']) $err[] = 'Tanggal lahir tidak valid.';
    elseif ($d['tgl_lahir'] > acuan()) $err[] = 'Tanggal lahir tidak boleh melewati tanggal acuan.';
    if (!in_array($d['jenis_kelamin'], ['L', 'P'], true)) $err[] = 'Jenis kelamin wajib dipilih.';
    if (mb_strlen($d['alamat']) > 200) $err[] = 'Alamat maksimal 200 karakter.';
    return [$d, $err];
}

if ($a === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_GET['id'] ?? '';
    try { pasien_hapus($id); flash('success', 'Pasien berhasil dihapus.'); }
    catch (PDOException $ex) {
        flash('danger', $ex->getCode() === '23000' ? 'Pasien ini tidak dapat dihapus karena memiliki riwayat kunjungan.' : 'Gagal menghapus pasien.');
    }
    redirect('?p=pasien');
}

if (in_array($a, ['tambah', 'ubah'], true)) {
    $id = $a === 'ubah' ? ($_GET['id'] ?? '') : null;
    $row = $id ? pasien_find($id) : ['nama' => '', 'tgl_lahir' => '', 'jenis_kelamin' => '', 'alamat' => ''];
    if (!$row) { flash('danger', 'Pasien tidak ditemukan.'); redirect('?p=pasien'); }
    $err = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$d, $err] = pasien_validasi($_POST);
        $row = array_merge($row, $d);
        if (!$err) { $nid = pasien_simpan($id, $d); flash('success', 'Data pasien tersimpan.'); redirect('?p=pasien&id=' . $nid); }
    }
    ?>
    <h3><?= $id ? 'Ubah' : 'Tambah' ?> Pasien</h3>
    <?php foreach ($err as $x): ?><div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
    <form method="post" class="card card-body shadow-sm" style="max-width:640px"><?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control" value="<?= e($row['nama']) ?>" required></div>
      <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tgl_lahir" class="form-control" max="<?= acuan() ?>" value="<?= e($row['tgl_lahir']) ?>" required></div>
      <div class="col-md-6 mb-3"><label class="form-label">Jenis Kelamin</label><select name="jenis_kelamin" class="form-select" required>
        <option value="">Pilih</option><option value="L" <?= $row['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="P" <?= $row['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option></select></div></div>
      <div class="mb-3"><label class="form-label">Alamat</label><input name="alamat" class="form-control" value="<?= e($row['alamat']) ?>"></div>
      <div><button class="btn btn-primary">Simpan</button> <a href="?p=pasien" class="btn btn-secondary">Batal</a></div>
    </form>
    <?php return;
}

// ---- Daftar (kiri) + detail & riwayat kunjungan (kanan): pola master-detail sesuai wireframe 4.2 ----
$qs = trim($_GET['q'] ?? ''); $lansia = ($_GET['f'] ?? '') === 'lansia'; $page = max(1, (int)($_GET['page'] ?? 1));
$idPilih = $_GET['id'] ?? '';
$pas = null;
if ($idPilih !== '') {
    $pas = pasien_find($idPilih);
    if (!$pas) { flash('danger', 'Pasien tidak ditemukan.'); redirect('?p=pasien'); }
}
[$rows, $total] = pasien_list($qs, $lansia, $page);
$paramUrl = ['p' => 'pasien', 'q' => $qs, 'f' => $lansia ? 'lansia' : '', 'page' => $page > 1 ? $page : ''];
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Data Pasien</h3><a href="?p=pasien&a=tambah" class="btn btn-primary">+ Pasien Baru</a></div>
<div class="row g-3">
  <div class="col-xl-5">
    <form class="row g-2 mb-3"><input type="hidden" name="p" value="pasien"><?php if ($pas): ?><input type="hidden" name="id" value="<?= e($pas['id_pasien']) ?>"><?php endif; ?>
      <div class="col-sm-6"><input name="q" class="form-control" placeholder="Cari nama / ID pasien..." value="<?= e($qs) ?>"></div>
      <div class="col-sm-4"><select name="f" class="form-select"><option value="">Semua</option><option value="lansia" <?= $lansia ? 'selected' : '' ?>>Lansia (&gt; <?= USIA_LANSIA ?> th)</option></select></div>
      <div class="col-auto"><button class="btn btn-outline-primary">Terapkan</button></div></form>
    <table class="table table-hover align-middle mb-2"><thead><tr><th>ID</th><th>Nama</th><th>Usia <span class="badge bg-secondary">4d</span></th></tr></thead><tbody>
    <?php foreach ($rows as $r):
        $href = '?' . http_build_query(array_merge($paramUrl, ['id' => $r['id_pasien']])); ?>
      <tr class="<?= $pas && $pas['id_pasien'] === $r['id_pasien'] ? 'table-primary' : '' ?>">
        <td><a href="<?= e($href) ?>"><?= e($r['id_pasien']) ?></a></td>
        <td><a href="<?= e($href) ?>" class="text-decoration-none text-body"><?= e($r['nama']) ?></a></td>
        <td><?= $r['usia'] ?> <?php if ($r['usia'] > USIA_LANSIA): ?><span class="badge bg-warning text-dark">lansia</span><?php endif; ?></td></tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="3" class="text-center text-muted">Data tidak ditemukan.</td></tr><?php endif; ?>
    </tbody></table>
    <div class="d-flex justify-content-between"><small class="text-muted"><?= $total ?> pasien</small>
      <?= pagination($total, $page, ['p' => 'pasien', 'q' => $qs, 'f' => $lansia ? 'lansia' : '', 'id' => $pas['id_pasien'] ?? '']) ?></div>
  </div>

  <div class="col-xl-7">
  <?php if (!$pas): ?>
    <div class="card card-body text-center text-muted">Pilih pasien dari daftar untuk melihat profil dan riwayat kunjungannya.</div>
  <?php else:
    $riwayat = pasien_riwayat($pas['id_pasien']);                // Soal 4b
    $ring = pasien_ringkas_tahun($pas['id_pasien']);             // Soal 4j
    $rutin = (int)$ring['jumlah'] > MIN_KUNJUNGAN_RUTIN;
    $thn = substr(acuan(), 0, 4); ?>
    <div class="card shadow-sm mb-3"><div class="card-body d-flex gap-3 align-items-center flex-wrap">
      <div class="avatar"><?= e(mb_strtoupper(mb_substr($pas['nama'], 0, 1))) ?></div>
      <div class="flex-grow-1"><h4 class="mb-0"><?= e($pas['nama']) ?></h4>
        <div class="text-muted"><?= e($pas['id_pasien']) ?> | <?= $pas['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?> | <?= tgl($pas['tgl_lahir']) ?> (<?= $pas['usia'] ?> tahun) | <?= e($pas['alamat']) ?></div>
        <div class="mt-1"><span class="me-3"><?= $ring['jumlah'] ?> kunjungan (<?= $thn ?>)</span><span class="me-3">Total <?= rupiah($ring['total']) ?></span>
          <?php if ($rutin): ?><span class="badge bg-success">Pasien rutin</span> <span class="badge bg-secondary">4j</span><?php endif; ?></div></div>
      <div class="no-print d-flex gap-1">
        <a class="btn btn-primary btn-sm" href="?p=kunjungan&a=tambah&id_pasien=<?= e($pas['id_pasien']) ?>">+ Kunjungan Baru</a>
        <a class="btn btn-outline-secondary btn-sm" href="?p=pasien&a=ubah&id=<?= e($pas['id_pasien']) ?>">Ubah</a>
        <?= delete_form('?p=pasien&a=hapus&id=' . $pas['id_pasien'], 'Hapus pasien ' . $pas['nama'] . '?') ?></div>
    </div></div>
    <h5>Riwayat Kunjungan <small class="text-muted">(terbaru di atas)</small> <span class="badge bg-secondary">4b</span></h5>
    <div class="timeline">
    <?php foreach ($riwayat as $r): ?>
      <div class="item"><strong><?= tgl($r['tgl_kunjungan']) ?></strong> · <?= e($r['nama_dokter']) ?>
        <div>Diagnosa: <?= e($r['diagnosa']) ?> · <?= rupiah($r['biaya']) ?>
        <a class="ms-2 small" href="?p=kunjungan&a=bukti&id=<?= e($r['id_kunjungan']) ?>">Bukti</a></div></div>
    <?php endforeach; if (!$riwayat): ?><p class="text-muted">Belum ada kunjungan.</p><?php endif; ?>
    </div>
  <?php endif; ?>
  </div>
</div>
