<?php
// Model DOKTER. Tanpa subquery.
function spesialis_list(): array { return all("SELECT DISTINCT spesialis FROM dokter ORDER BY spesialis"); }

function dokter_where(string $spes, string $q): array {
    $w = '(d.nama_dokter LIKE ? OR d.id_dokter LIKE ?)'; $p = ["%$q%", "%$q%"];
    if ($spes !== '') { $w .= ' AND d.spesialis = ?'; $p[] = $spes; }
    return [$w, $p];
}
// $lebihDari: null = semua dokter; angka n = hanya dokter dengan pasien berbeda > n
function dokter_list(string $spes, string $q, ?int $lebihDari, int $page): array {
    [$w, $p] = dokter_where($spes, $q);
    $having = ''; $ph = [];
    if ($lebihDari !== null) { $having = 'HAVING COUNT(DISTINCT k.id_pasien) > ?'; $ph[] = $lebihDari; }
    $off = ($page - 1) * PER_PAGE; $lim = PER_PAGE;
    // Soal 4a (filter spesialis), 4e (jumlah pasien berbeda), 4i (jumlah_kunjungan = 0 -> belum menangani)
    $rows = all("-- Soal 4a, 4e, 4i
                 SELECT d.id_dokter, d.nama_dokter, d.spesialis,
                        COUNT(k.id_kunjungan) AS jumlah_kunjungan,
                        COUNT(DISTINCT k.id_pasien) AS jumlah_pasien
                 FROM dokter d LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter
                 WHERE $w GROUP BY d.id_dokter, d.nama_dokter, d.spesialis $having
                 ORDER BY d.id_dokter LIMIT $lim OFFSET $off", array_merge($p, $ph));
    $all = all("SELECT d.id_dokter FROM dokter d LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter
                WHERE $w GROUP BY d.id_dokter $having", array_merge($p, $ph));
    return [$rows, count($all)];
}
function dokter_all(): array { return all("SELECT id_dokter, nama_dokter, spesialis FROM dokter ORDER BY nama_dokter"); }
function dokter_find(string $id): ?array { return one("SELECT * FROM dokter WHERE id_dokter = ?", [$id]); }
function dokter_simpan(?string $id, array $d): string {
    $db = db(); $db->beginTransaction();
    try {
        if ($id === null) {
            $id = next_id('dokter', 'id_dokter', 'D');
            q("INSERT INTO dokter (id_dokter, nama_dokter, spesialis) VALUES (?,?,?)", [$id, $d['nama_dokter'], $d['spesialis']]);
        } else {
            q("UPDATE dokter SET nama_dokter = ?, spesialis = ? WHERE id_dokter = ?", [$d['nama_dokter'], $d['spesialis'], $id]);
        }
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
    return $id;
}
function dokter_hapus(string $id): void { q("DELETE FROM dokter WHERE id_dokter = ?", [$id]); }
