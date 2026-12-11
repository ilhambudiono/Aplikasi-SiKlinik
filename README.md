# SiKlinik – Sistem Informasi Klinik (Mini Proyek Basis Data Lanjut)

Aplikasi pendaftaran pasien, rekam kunjungan, dan laporan klinik. Studi Kasus 4, basis data `db_klinik`.
Teknologi: PHP 8.1+ (native, PDO) · MySQL/MariaDB · Bootstrap 5 & Chart.js (CDN).

**Kelompok:** (isi nama, NIM, dan branch tiap anggota)

**Video demo:** (isi tautan)

## Prasyarat
PHP 8.1+ dengan ekstensi `pdo_mysql` dan `mbstring`, serta MySQL/MariaDB. Koneksi internet (Bootstrap & Chart.js dimuat dari CDN).

## Instalasi dari nol
1. Impor basis data secara berurutan:
   ```
   mysql -u root -p < database/01_schema_dan_data.sql
   mysql -u root -p < database/02_tambahan.sql
   ```
2. (Opsional) atur kredensial lewat environment variable, default `root` tanpa password:
   `DB_HOST DB_NAME DB_USER DB_PASS` (jangan menulis password asli di berkas yang di-commit).
3. Jalankan: `php -S localhost:8000 -t public` lalu buka http://localhost:8000 — **tanpa login, aplikasi langsung membuka Dashboard**.
4. `config/config.php`: `MODE_DEMO=true` memakai `TANGGAL_ACUAN = 2026-11-13` (hasil identik dengan dokumen latihan);
   ubah ke `false` untuk memakai tanggal hari ini. Jika muncul "Galat basis data", set `DEBUG=true` untuk melihat penyebabnya.

## Akses
Aplikasi **tidak memakai login**. Petugas pendaftaran dan kepala klinik memakai aplikasi yang sama: alamat utama langsung
menampilkan Dashboard, dan seluruh menu (Dashboard, Pasien, Dokter, Kunjungan, Laporan) selalu tersedia di sidebar.

## Pemetaan Soal → Fitur → Fungsi
| Soal | Fitur | Fungsi | Berkas |
|---|---|---|---|
| 4a | Filter spesialis dokter | `dokter_list` | `app/models/dokter.php` |
| 4b | Linimasa riwayat kunjungan pasien | `pasien_riwayat` | `app/models/pasien.php` |
| 4c | Kinerja dokter per bulan (dasbor) | `dash_kinerja` | `app/models/dashboard.php` |
| 4d | Kolom usia + filter lansia | `pasien_list` | `app/models/pasien.php` |
| 4e | Dokter dengan > 2 pasien berbeda | `dokter_list` | `app/models/dokter.php` |
| 4f | Komposisi L/P | `dash_gender` | `app/models/dashboard.php` |
| 4g | 5 diagnosa terbanyak | `dash_diagnosa` | `app/models/dashboard.php` |
| 4h | Rata-rata biaya per spesialis | `lap_biaya_spesialis` | `app/models/laporan.php` |
| 4i | Dokter belum menangani pasien | `dash_dokter_nol`, `dokter_list` | `app/models/dashboard.php`, `dokter.php` |
| 4j | Pasien rutin (> 3 kunjungan/tahun) | `lap_pasien_rutin`, `pasien_ringkas_tahun` | `app/models/laporan.php`, `pasien.php` |

Daftar SQL lengkap per soal: [`docs/DAFTAR_QUERY.md`](docs/DAFTAR_QUERY.md). Lembar pengujian: [`docs/LEMBAR_PENGUJIAN.md`](docs/LEMBAR_PENGUJIAN.md).

## Struktur proyek
```
config/config.php        koneksi DB, TANGGAL_ACUAN, konstanta aturan bisnis
database/                skrip skema + data awal, objek tambahan (kunjungan_log)
app/lib/                 db (PDO), format (Rp/tanggal), helpers (flash, CSRF, paginasi)
app/models/              seluruh query SQL (berkomentar kode soal)
app/pages/               controller + templat per halaman (Pasien memakai pola master–detail, Gambar 28 modul)
app/views/layout.php     navbar, sidebar, notifikasi, modal hapus
public/                  index.php (front controller), css, js
docs/                    daftar query, lembar pengujian, rencana commit, tangkapan layar
```

## Aturan bisnis yang diterapkan
Usia dihitung dengan `TIMESTAMPDIFF`, tidak disimpan · biaya > 0 · tanggal kunjungan ≤ tanggal acuan ·
kunjungan tidak dihapus, koreksi dicatat di `kunjungan_log` dalam satu transaksi dengan UPDATE-nya ·
laporan bulanan memakai pemilih bulan · seluruh input memakai prepared statement · DML ganda memakai transaksi ·
pelanggaran foreign key → pesan ramah · token CSRF pada semua POST · tanpa subquery.
