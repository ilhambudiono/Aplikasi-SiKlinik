<?php
// Model LAPORAN. Tanpa subquery.
function lap_biaya_spesialis(): array {
    return all("-- Soal 4h: rata-rata biaya per spesialis
                SELECT d.spesialis, COUNT(k.id_kunjungan) AS jumlah_kunjungan, ROUND(AVG(k.biaya), 0) AS rata_biaya
                FROM dokter d INNER JOIN kunjungan k ON d.id_dokter = k.id_dokter
                GROUP BY d.spesialis ORDER BY rata_biaya DESC");
}
function lap_pasien_rutin(int $tahun): array {
    return all("-- Soal 4j: pasien rutin (> 3 kunjungan dalam satu tahun)
                SELECT p.id_pasien, p.nama, COUNT(k.id_kunjungan) AS jumlah_kunjungan, SUM(k.biaya) AS total_biaya
                FROM pasien p INNER JOIN kunjungan k ON p.id_pasien = k.id_pasien
                WHERE YEAR(k.tgl_kunjungan) = ?
                GROUP BY p.id_pasien, p.nama HAVING COUNT(k.id_kunjungan) > ?
                ORDER BY jumlah_kunjungan DESC", [$tahun, MIN_KUNJUNGAN_RUTIN]);
}
