# Daftar Query SQL per Fitur (Soal 4a–4j)

Diambil dari `app/models/`. Semua query tanpa subquery; nilai masukan pengguna diikat dengan `?` (prepared statement). Bagian `$w`/`$having` dibentuk dari kondisi tetap, bukan dari input mentah.

## Soal 4a, 4e, 4i
`dokter.php` → `dokter_list()`

```sql
-- Soal 4a, 4e, 4i
SELECT d.id_dokter, d.nama_dokter, d.spesialis,
COUNT(k.id_kunjungan) AS jumlah_kunjungan,
COUNT(DISTINCT k.id_pasien) AS jumlah_pasien
FROM dokter d LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter
WHERE $w GROUP BY d.id_dokter, d.nama_dokter, d.spesialis $having
ORDER BY d.id_dokter LIMIT $lim OFFSET $off
```

## Soal 4b
`pasien.php` → `pasien_riwayat()`

```sql
-- Soal 4b: linimasa riwayat kunjungan (terbaru di atas)
SELECT k.id_kunjungan, k.tgl_kunjungan, k.diagnosa, k.biaya, d.nama_dokter, d.spesialis
FROM kunjungan k INNER JOIN dokter d ON k.id_dokter = d.id_dokter
WHERE k.id_pasien = ? ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC
```

## Soal 4c
`dashboard.php` → `dash_kinerja()`

```sql
-- Soal 4c: kunjungan & pendapatan tiap dokter pada bulan terpilih
SELECT d.nama_dokter, COUNT(k.id_kunjungan) AS jumlah_kunjungan, SUM(k.biaya) AS pendapatan
FROM dokter d INNER JOIN kunjungan k ON d.id_dokter = k.id_dokter
WHERE YEAR(k.tgl_kunjungan) = ? AND MONTH(k.tgl_kunjungan) = ?
GROUP BY d.id_dokter, d.nama_dokter ORDER BY d.id_dokter
```

## Soal 4d
`pasien.php` → `pasien_list()`

```sql
-- Soal 4d: kolom usia + filter lansia (> 60) terhadap tanggal acuan
SELECT p.id_pasien, p.nama, p.tgl_lahir, p.jenis_kelamin, p.alamat,
TIMESTAMPDIFF(YEAR, p.tgl_lahir, ?) AS usia
FROM pasien p WHERE $w ORDER BY p.id_pasien LIMIT $lim OFFSET $off
```

## Soal 4d
`pasien.php` → `pasien_find()`

```sql
-- Soal 4d: usia dihitung dari tgl_lahir
SELECT p.*, TIMESTAMPDIFF(YEAR, p.tgl_lahir, ?) AS usia FROM pasien p WHERE p.id_pasien = ?
```

## Soal 4f
`dashboard.php` → `dash_gender()`

```sql
-- Soal 4f: komposisi pasien per jenis kelamin
SELECT jenis_kelamin, COUNT(*) AS jumlah FROM pasien GROUP BY jenis_kelamin ORDER BY jenis_kelamin
```

## Soal 4g
`dashboard.php` → `dash_diagnosa()`

```sql
-- Soal 4g: 5 diagnosa terbanyak
SELECT diagnosa, COUNT(*) AS jumlah FROM kunjungan
GROUP BY diagnosa ORDER BY jumlah DESC, MAX(id_kunjungan) ASC LIMIT 5
```

## Soal 4h
`laporan.php` → `lap_biaya_spesialis()`

```sql
-- Soal 4h: rata-rata biaya per spesialis
SELECT d.spesialis, COUNT(k.id_kunjungan) AS jumlah_kunjungan, ROUND(AVG(k.biaya), 0) AS rata_biaya
FROM dokter d INNER JOIN kunjungan k ON d.id_dokter = k.id_dokter
GROUP BY d.spesialis ORDER BY rata_biaya DESC
```

## Soal 4i
`dashboard.php` → `dash_dokter_nol()`

```sql
-- Soal 4i: dokter yang belum pernah menangani pasien
SELECT d.id_dokter, d.nama_dokter, d.spesialis FROM dokter d
LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter WHERE k.id_kunjungan IS NULL ORDER BY d.id_dokter
```

## Soal 4j
`laporan.php` → `lap_pasien_rutin()`

```sql
-- Soal 4j: pasien rutin (> 3 kunjungan dalam satu tahun)
SELECT p.id_pasien, p.nama, COUNT(k.id_kunjungan) AS jumlah_kunjungan, SUM(k.biaya) AS total_biaya
FROM pasien p INNER JOIN kunjungan k ON p.id_pasien = k.id_pasien
WHERE YEAR(k.tgl_kunjungan) = ?
GROUP BY p.id_pasien, p.nama HAVING COUNT(k.id_kunjungan) > ?
ORDER BY jumlah_kunjungan DESC
```

## Soal 4j (per pasien)
`pasien.php` → `pasien_ringkas_tahun()`

```sql
-- Soal 4j (per pasien): jumlah kunjungan & total biaya pada tahun acuan
SELECT COUNT(k.id_kunjungan) AS jumlah, COALESCE(SUM(k.biaya),0) AS total
FROM kunjungan k WHERE k.id_pasien = ? AND YEAR(k.tgl_kunjungan) = ?
```
