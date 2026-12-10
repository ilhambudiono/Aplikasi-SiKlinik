<?php
$a = $_GET['a'] ?? 'index';

if ($a === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try { dokter_hapus($_GET['id'] ?? ''); flash('success', 'Dokter berhasil dihapus.'); }
    catch (PDOException $ex) {
        flash('danger', $ex->getCode() === '23000' ? 'Dokter ini tidak dapat dihapus karena memiliki riwayat kunjungan.' : 'Gagal menghapus dokter.');
    }
    redirect('?p=dokter');
}

if (in_array($a, ['tambah', 'ubah'], true)) {
    $id = $a === 'ubah' ? ($_GET['id'] ?? '') : null;
    $row = $id ? dokter_find($id) : ['nama_dokter' => '', 'spesialis' => ''];
    if (!$row) { flash('danger', 'Dokter tidak ditemukan.'); redirect('?p=dokter'); }
    $err = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $row['nama_dokter'] = trim($_POST['nama_dokter'] ?? ''); $row['spesialis'] = trim($_POST['spesialis'] ?? '');
        if ($row['nama_dokter'] === '' || mb_strlen($row['nama_dokter']) > 100) $err[] = 'Nama dokter wajib diisi (maks. 100 karakter).';
        if ($row['spesialis'] === '' || mb_strlen($row['spesialis']) > 50) $err[] = 'Spesialis wajib diisi (maks. 50 karakter).';
        if (!$err) { dokter_simpan($id, $row); flash('success', 'Data dokter tersimpan.'); redirect('?p=dokter'); }
    }
    ?>
    <h3><?= $id ? 'Ubah' : 'Tambah' ?> Dokter</h3>
    <?php foreach ($err as $x): ?><div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
    <form method="post" class="card card-body shadow-sm" style="max-width:560px"><?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Nama Dokter</label><input name="nama_dokter" class="form-control" value="<?= e($row['nama_dokter']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Spesialis</label><input name="spesialis" list="dl" class="form-control" value="<?= e($row['spesialis']) ?>" required>
        <datalist id="dl"><?php foreach (spesialis_list() as $s): ?><option value="<?= e($s['spesialis']) ?>"><?php endforeach; ?></datalist></div>
      <div><button class="btn btn-primary">Simpan</button> <a href="?p=dokter" class="btn btn-secondary">Batal</a></div>
    </form>
    <?php return;
}

$spes = trim($_GET['spesialis'] ?? ''); $qs = trim($_GET['q'] ?? '');
$banyak = ($_GET['f'] ?? '') === 'banyak';                    // Soal 4e: hanya dokter dengan > 2 pasien berbeda
$page = max(1, (int)($_GET['page'] ?? 1));
[$rows, $total] = dokter_list($spes, $qs, $banyak ? MIN_PASIEN_DOKTER : null, $page);   // Soal 4a, 4e, 4i
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Data Dokter</h3><a href="?p=dokter&a=tambah" class="btn btn-primary">+ Dokter Baru</a></div>
<form class="row g-2 mb-3"><input type="hidden" name="p" value="dokter">
  <div class="col-md-4"><input name="q" class="form-control" placeholder="Cari nama / ID dokter..." value="<?= e($qs) ?>"></div>
  <div class="col-md-3"><select name="spesialis" class="form-select"><option value="">Semua spesialis</option>
    <?php foreach (spesialis_list() as $s): ?><option <?= $spes === $s['spesialis'] ? 'selected' : '' ?>><?= e($s['spesialis']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><select name="f" class="form-select"><option value="">Semua jumlah pasien</option>
    <option value="banyak" <?= $banyak ? 'selected' : '' ?>>Pasien berbeda &gt; <?= MIN_PASIEN_DOKTER ?></option></select></div>
  <div class="col-auto"><button class="btn btn-outline-primary">Terapkan</button></div></form>
<table class="table table-hover align-middle"><thead><tr><th>ID</th><th>Nama</th><th>Spesialis <span class="badge bg-secondary">4a</span></th>
  <th class="text-end">Kunjungan</th><th class="text-end">Pasien berbeda <span class="badge bg-secondary">4e</span></th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
  <tr class="<?= $r['jumlah_kunjungan'] == 0 ? 'table-secondary' : '' ?>"><td><?= e($r['id_dokter']) ?></td><td><?= e($r['nama_dokter']) ?></td><td><?= e($r['spesialis']) ?></td>
  <td class="text-end"><?= $r['jumlah_kunjungan'] ?></td><td class="text-end"><?= $r['jumlah_pasien'] ?></td>
  <td><?php if ($r['jumlah_kunjungan'] == 0): ?><span class="badge bg-secondary">Belum menangani (4i)</span><?php else: ?><span class="badge bg-success">Aktif</span><?php endif; ?></td>
  <td><a class="btn btn-sm btn-outline-secondary" href="?p=dokter&a=ubah&id=<?= e($r['id_dokter']) ?>">Ubah</a>
    <?= delete_form('?p=dokter&a=hapus&id=' . $r['id_dokter'], 'Hapus ' . $r['nama_dokter'] . '?') ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada dokter yang sesuai filter.</td></tr><?php endif; ?>
</tbody></table>
<div class="d-flex justify-content-between"><small class="text-muted"><?= $total ?> dokter</small><?= pagination($total, $page, ['p' => 'dokter', 'q' => $qs, 'spesialis' => $spes, 'f' => $banyak ? 'banyak' : '']) ?></div>
