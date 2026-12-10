<?php
// Kredensial dibaca dari environment variable (jangan commit password asli).
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'db_klinik');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

define('MODE_DEMO', true);               // true = pakai TANGGAL_ACUAN, false = tanggal hari ini (CURDATE)
define('TANGGAL_ACUAN', '2026-11-13');
define('BULAN_DEFAULT', '2026-10');      // bulan awal dasbor pada mode demo (sesuai wireframe)
define('PER_PAGE', 10);
define('USIA_LANSIA', 60);               // lansia: usia > 60
define('MIN_KUNJUNGAN_RUTIN', 3);        // pasien rutin: > 3 kunjungan/tahun
define('MIN_PASIEN_DOKTER', 2);          // filter Soal 4e: dokter dengan > 2 pasien berbeda
define('DEBUG', false);                  // true = tampilkan pesan galat SQL (hanya saat pengembangan)
