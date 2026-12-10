<?php
// Model KUNJUNGAN: daftar, registrasi, koreksi (dengan log). Data kunjungan tidak pernah dihapus.
function kunjungan_list(string $bulan, string $q, int $page): array {
    $w = '(p.nama LIKE ? OR d.nama_dokter LIKE ? OR k.diagnosa LIKE ?)'; $p = ["%$q%", "%$q%", "%$q%"];
    if ($bulan !== '') { $w .= ' AND YEAR(k.tgl_kunjungan) = ? AND MONTH(k.tgl_kunjungan) = ?'; [$y, $m] = explode('-', $bulan); $p[] = (int)$y; $p[] = (int)$m; }
    $off = ($page - 1) * PER_PAGE; $lim = PER_PAGE;
    $rows = all("SELECT k.*, p.nama, d.nama_dokter FROM kunjungan k
                 INNER JOIN pasien p ON k.id_pasien = p.id_pasien
                 INNER JOIN dokter d ON k.id_dokter = d.id_dokter
                 WHERE $w ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC LIMIT $lim OFFSET $off", $p);
    $t = one("SELECT COUNT(*) AS n FROM kunjungan k INNER JOIN pasien p ON k.id_pasien = p.id_pasien
              INNER JOIN dokter d ON k.id_dokter = d.id_dokter WHERE $w", $p);
    return [$rows, (int)$t['n']];
}
function kunjungan_find(string $id): ?array {
    return one("SELECT k.*, p.nama, p.tgl_lahir, p.jenis_kelamin, p.alamat, d.nama_dokter, d.spesialis
                FROM kunjungan k INNER JOIN pasien p ON k.id_pasien = p.id_pasien
                INNER JOIN dokter d ON k.id_dokter = d.id_dokter WHERE k.id_kunjungan = ?", [$id]);
}
function kunjungan_tambah(array $d): string {
    $db = db(); $db->beginTransaction();
    try {
        $id = next_id('kunjungan', 'id_kunjungan', 'K');
        q("INSERT INTO kunjungan (id_kunjungan, id_pasien, id_dokter, tgl_kunjungan, diagnosa, biaya) VALUES (?,?,?,?,?,?)",
          [$id, $d['id_pasien'], $d['id_dokter'], $d['tgl_kunjungan'], $d['diagnosa'], $d['biaya']]);
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
    return $id;
}
// Koreksi = UPDATE + catatan log dalam SATU transaksi.
function kunjungan_koreksi(string $id, array $d): void {
    $db = db(); $db->beginTransaction();
    try {
        $lama = one("SELECT id_dokter, tgl_kunjungan, diagnosa, biaya FROM kunjungan WHERE id_kunjungan = ?", [$id]);
        q("UPDATE kunjungan SET id_dokter = ?, tgl_kunjungan = ?, diagnosa = ?, biaya = ? WHERE id_kunjungan = ?",
          [$d['id_dokter'], $d['tgl_kunjungan'], $d['diagnosa'], $d['biaya'], $id]);
        q("INSERT INTO kunjungan_log (id_kunjungan, id_dokter_lama, tgl_lama, diagnosa_lama, biaya_lama,
                                      id_dokter_baru, tgl_baru, diagnosa_baru, biaya_baru) VALUES (?,?,?,?,?,?,?,?,?)",
          [$id, $lama['id_dokter'], $lama['tgl_kunjungan'], $lama['diagnosa'], $lama['biaya'],
               $d['id_dokter'], $d['tgl_kunjungan'], $d['diagnosa'], $d['biaya']]);
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
}
function kunjungan_log_list(?string $idKunjungan = null): array {
    $w = $idKunjungan ? 'WHERE l.id_kunjungan = ?' : ''; $p = $idKunjungan ? [$idKunjungan] : [];
    return all("SELECT l.*, p.nama, dl.nama_dokter AS dokter_lama, db.nama_dokter AS dokter_baru
                FROM kunjungan_log l
                INNER JOIN kunjungan k ON l.id_kunjungan = k.id_kunjungan
                INNER JOIN pasien p ON k.id_pasien = p.id_pasien
                LEFT JOIN dokter dl ON l.id_dokter_lama = dl.id_dokter
                LEFT JOIN dokter db ON l.id_dokter_baru = db.id_dokter
                $w ORDER BY l.waktu DESC, l.id_log DESC LIMIT 50", $p);
}
