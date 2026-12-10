-- SiKlinik: objek tambahan (struktur tabel inti TIDAK diubah). Jalankan setelah 01_schema_dan_data.sql
USE db_klinik;

-- Log koreksi kunjungan: data kunjungan tidak dihapus, hanya dikoreksi dengan UPDATE yang dicatat waktunya.
CREATE TABLE IF NOT EXISTS kunjungan_log (
  id_log         INT AUTO_INCREMENT PRIMARY KEY,
  id_kunjungan   VARCHAR(10) NOT NULL,
  id_dokter_lama VARCHAR(10),
  tgl_lama       DATE,
  diagnosa_lama  VARCHAR(100),
  biaya_lama     DECIMAL(12,0),
  id_dokter_baru VARCHAR(10),
  tgl_baru       DATE,
  diagnosa_baru  VARCHAR(100),
  biaya_baru     DECIMAL(12,0),
  waktu          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_log_kunjungan FOREIGN KEY (id_kunjungan) REFERENCES kunjungan(id_kunjungan)
) ENGINE=InnoDB;

-- Catatan: aplikasi tidak memakai login, sehingga tabel users tidak diperlukan.
-- Bila basis data lama Anda masih memiliki tabel users, boleh dihapus:
--   DROP TABLE IF EXISTS users;
