<?php
// Model DASBOR. Tanpa subquery.
function dash_kartu(int $y, int $m): array {
    return [
        'pasien' => one("SELECT COUNT(*) AS n FROM pasien")['n'],
        'dokter' => one("SELECT COUNT(*) AS n FROM dokter")['n'],
        'bulan'  => one("SELECT COUNT(*) AS n, COALESCE(SUM(biaya),0) AS total FROM kunjungan
                         WHERE YEAR(tgl_kunjungan) = ? AND MONTH(tgl_kunjungan) = ?", [$y, $m]),
    ];
}
function dash_kinerja(int $y, int $m): array {
    return all("-- Soal 4c: kunjungan & pendapatan tiap dokter pada bulan terpilih
                SELECT d.nama_dokter, COUNT(k.id_kunjungan) AS jumlah_kunjungan, SUM(k.biaya) AS pendapatan
                FROM dokter d INNER JOIN kunjungan k ON d.id_dokter = k.id_dokter
                WHERE YEAR(k.tgl_kunjungan) = ? AND MONTH(k.tgl_kunjungan) = ?
                GROUP BY d.id_dokter, d.nama_dokter ORDER BY d.id_dokter", [$y, $m]);
}
function dash_gender(): array {
    return all("-- Soal 4f: komposisi pasien per jenis kelamin
                SELECT jenis_kelamin, COUNT(*) AS jumlah FROM pasien GROUP BY jenis_kelamin ORDER BY jenis_kelamin");
}
function dash_diagnosa(): array {
    // Urutan seri (jumlah sama) dibuat deterministik: MAX(id_kunjungan) naik -> sesuai wireframe (ISPA sebelum Hipertensi).
    return all("-- Soal 4g: 5 diagnosa terbanyak
                SELECT diagnosa, COUNT(*) AS jumlah FROM kunjungan
                GROUP BY diagnosa ORDER BY jumlah DESC, MAX(id_kunjungan) ASC LIMIT 5");
}
function dash_dokter_nol(): array {
    return all("-- Soal 4i: dokter yang belum pernah menangani pasien
                SELECT d.id_dokter, d.nama_dokter, d.spesialis FROM dokter d
                LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter WHERE k.id_kunjungan IS NULL ORDER BY d.id_dokter");
}
