# Lampiran A – Lembar Pengujian SiKlinik

Diuji pada **data awal** (`01_schema_dan_data.sql`) dengan **tanggal acuan 13 November 2026** (`MODE_DEMO = true`).
Pengujian tulis (DML) mengubah data; jalankan **setelah** pengujian baca, atau impor ulang SQL sebelum mengulang.
Kolom *Sesuai?* dan *Bukti* diisi anggota saat menguji; "Gbr." mengacu ke berkas di `docs/screenshot/`.

## A. Pengujian baca (Soal 4a–4j)

| No | Soal | Halaman / Fitur | Langkah | Hasil yang seharusnya tampil | Sesuai? | Bukti |
|---|---|---|---|---|---|---|
| 1 | 4a | Dokter – filter spesialis | Pilih spesialis *Anak* | 1 dokter: D002 dr. Sinta Wulandari, Sp.A | ☐ Ya ☐ Tidak | Gbr. 04 |
| 2 | 4b | Pasien P001 – riwayat (master–detail) | Klik P001 Budi Santoso di daftar; detail muncul di sisi kanan | 4 kunjungan, terbaru di atas: 05/10 dr. Arif · 22/08 dr. Teguh · 18/05 dr. Teguh · 10/02 dr. Arif (2026) | ☐ Ya ☐ Tidak | Gbr. 03 |
| 3 | 4c | Dasbor – kinerja dokter | Bulan Oktober 2026 | dr. Arif 2 / Rp300.000 · dr. Sinta 1 / Rp200.000 · dr. Teguh 2 / Rp750.000; kartu: 6 pasien, 4 dokter, 5 kunjungan, Rp1.250.000 | ☐ Ya ☐ Tidak | Gbr. 07 |
| 4 | 4d | Pasien – kolom usia & filter lansia | Lihat daftar, lalu filter *Lansia* | Usia: P001 41, P002 68, P003 7, P004 64, P005 31, P006 5. Filter lansia: P002 Ani Suryani, P004 Sri Wahyuni | ☐ Ya ☐ Tidak | Gbr. 02 |
| 5 | 4e | Dokter – pasien berbeda | Pilih filter *Pasien berbeda > 2* | 1 dokter: dr. Teguh Prakoso, Sp.PD (3 pasien berbeda) | ☐ Ya ☐ Tidak | Gbr. 04 |
| 6 | 4f | Dasbor – komposisi pasien | Lihat grafik | Laki-laki 3 (50%), Perempuan 3 (50%) | ☐ Ya ☐ Tidak | Gbr. 07 |
| 7 | 4g | Dasbor – 5 diagnosa terbanyak | Lihat daftar | ISPA 3 · Hipertensi 3 · Demam 2 · Diabetes Melitus 2 · Gastritis 1 | ☐ Ya ☐ Tidak | Gbr. 07 |
| 8 | 4h | Laporan – biaya per spesialis | Buka Laporan | Penyakit Dalam Rp375.000 (6) · Anak Rp200.000 (2) · Umum Rp133.333 (3) | ☐ Ya ☐ Tidak | Gbr. 08 |
| 9 | 4i | Dasbor & Dokter – belum menangani | Lihat panel dan daftar dokter | dr. Laras Ayu, Sp.KK (Kulit), 0 kunjungan; baris abu-abu di daftar dokter | ☐ Ya ☐ Tidak | Gbr. 04, 07 |
| 10 | 4j | Laporan & detail pasien – pasien rutin | Laporan tahun 2026; detail P001 | Budi Santoso, 4 kunjungan, Rp1.000.000, lencana *Pasien rutin* | ☐ Ya ☐ Tidak | Gbr. 03, 08 |

## B. Pengujian tulis, validasi, dan keamanan

| No | Fitur | Langkah | Hasil yang seharusnya | Sesuai? | Bukti |
|---|---|---|---|---|---|
| 11 | Registrasi kunjungan | Pasien P005, dokter D001, tanggal 13/11/2026, diagnosa Flu, biaya 120000 | Tersimpan sebagai K012, diarahkan ke halaman bukti cetak | ☐ Ya ☐ Tidak | Gbr. 05 |
| 12 | Validasi biaya | Biaya 0 | Ditolak: "Biaya harus berupa bilangan bulat lebih dari 0." | ☐ Ya ☐ Tidak | |
| 13 | Validasi tanggal | Tanggal 01/12/2026 (setelah acuan) | Ditolak: tanggal tidak boleh melewati tanggal acuan | ☐ Ya ☐ Tidak | |
| 14 | Koreksi + log | Koreksi K012: dokter D003, diagnosa dan biaya diubah | Data berubah; riwayat koreksi menampilkan nilai sebelum dan sesudah beserta waktunya | ☐ Ya ☐ Tidak | Gbr. 06 |
| 15 | Kunjungan tidak dapat dihapus | Cek daftar kunjungan | Tidak ada tombol hapus, hanya Bukti dan Koreksi | ☐ Ya ☐ Tidak | |
| 16 | Proteksi foreign key | Hapus pasien P001 | Ditolak: "Pasien ini tidak dapat dihapus karena memiliki riwayat kunjungan." | ☐ Ya ☐ Tidak | |
| 17 | Hapus dokter tanpa riwayat | Hapus D004 (setelah konfirmasi modal) | Berhasil; D004 hilang dari daftar. Hapus dokter ber-riwayat ditolak dengan pesan ramah | ☐ Ya ☐ Tidak | |
| 18 | Token CSRF | Kirim POST tanpa token | Ditolak dengan kode 419 | ☐ Ya ☐ Tidak | |
| 19 | Tanpa login | Buka alamat utama aplikasi (http://localhost:8000) | Langsung tampil Dashboard tanpa form login; sidebar memuat Dashboard, Pasien, Dokter, Kunjungan, Laporan | ☐ Ya ☐ Tidak | Gbr. 01 |
| 20 | Pencarian & paginasi | Cari "Budi" di Pasien; cari "Arif" di Dokter | Hasil terfilter; paginasi muncul bila > 10 baris | ☐ Ya ☐ Tidak | |
