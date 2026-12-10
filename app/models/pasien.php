<?php
// Model PASIEN. Tanpa subquery. Komentar "-- Soal 4x" di dalam SQL = kode soal latihan.
function pasien_where(string $q, bool $lansia): array {
    $w = '(p.nama LIKE ? OR p.id_pasien LIKE ?)';
    $p = ["%$q%", "%$q%"];
    if ($lansia) { $w .= ' AND TIMESTAMPDIFF(YEAR, p.tgl_lahir, ?) > ?'; $p[] = acuan(); $p[] = USIA_LANSIA; }
    return [$w, $p];
}
function pasien_list(string $q, bool $lansia, int $page): array {
    [$w, $p] = pasien_where($q, $lansia);
    $off = ($page - 1) * PER_PAGE; $lim = PER_PAGE;
    $rows = all("-- Soal 4d: kolom usia + filter lansia (> 60) terhadap tanggal acuan
                 SELECT p.id_pasien, p.nama, p.tgl_lahir, p.jenis_kelamin, p.alamat,
                        TIMESTAMPDIFF(YEAR, p.tgl_lahir, ?) AS usia
                 FROM pasien p WHERE $w ORDER BY p.id_pasien LIMIT $lim OFFSET $off", array_merge([acuan()], $p));
    $t = one("SELECT COUNT(*) AS n FROM pasien p WHERE $w", $p);
    return [$rows, (int)$t['n']];
}
function pasien_find(string $id): ?array {
    return one("-- Soal 4d: usia dihitung dari tgl_lahir
                SELECT p.*, TIMESTAMPDIFF(YEAR, p.tgl_lahir, ?) AS usia FROM pasien p WHERE p.id_pasien = ?", [acuan(), $id]);
}
function pasien_riwayat(string $id): array {
    return all("-- Soal 4b: linimasa riwayat kunjungan (terbaru di atas)
                SELECT k.id_kunjungan, k.tgl_kunjungan, k.diagnosa, k.biaya, d.nama_dokter, d.spesialis
                FROM kunjungan k INNER JOIN dokter d ON k.id_dokter = d.id_dokter
                WHERE k.id_pasien = ? ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC", [$id]);
}
function pasien_ringkas_tahun(string $id): array {
    return one("-- Soal 4j (per pasien): jumlah kunjungan & total biaya pada tahun acuan
                SELECT COUNT(k.id_kunjungan) AS jumlah, COALESCE(SUM(k.biaya),0) AS total
                FROM kunjungan k WHERE k.id_pasien = ? AND YEAR(k.tgl_kunjungan) = ?", [$id, (int)substr(acuan(), 0, 4)]);
}
function pasien_simpan(?string $id, array $d): string {
    $db = db(); $db->beginTransaction();
    try {
        if ($id === null) {
            $id = next_id('pasien', 'id_pasien', 'P');
            q("INSERT INTO pasien (id_pasien, nama, tgl_lahir, jenis_kelamin, alamat) VALUES (?,?,?,?,?)",
              [$id, $d['nama'], $d['tgl_lahir'], $d['jenis_kelamin'], $d['alamat']]);
        } else {
            q("UPDATE pasien SET nama = ?, tgl_lahir = ?, jenis_kelamin = ?, alamat = ? WHERE id_pasien = ?",
              [$d['nama'], $d['tgl_lahir'], $d['jenis_kelamin'], $d['alamat'], $id]);
        }
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
    return $id;
}
function pasien_hapus(string $id): void { q("DELETE FROM pasien WHERE id_pasien = ?", [$id]); }
function pasien_semua(): array { return all("SELECT id_pasien, nama FROM pasien ORDER BY nama"); }
