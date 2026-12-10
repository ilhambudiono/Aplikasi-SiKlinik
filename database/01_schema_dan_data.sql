-- SiKlinik: skema & data awal (direkonstruksi dari wireframe mini proyek)
-- Jika Anda punya skrip resmi dari dokumen latihan, gunakan itu sebagai pengganti berkas ini.
DROP DATABASE IF EXISTS db_klinik;
CREATE DATABASE db_klinik CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_klinik;

CREATE TABLE pasien (
  id_pasien     VARCHAR(10)  PRIMARY KEY,
  nama          VARCHAR(100) NOT NULL,
  tgl_lahir     DATE         NOT NULL,
  jenis_kelamin CHAR(1)      NOT NULL,          -- 'L' / 'P'
  alamat        VARCHAR(200)
) ENGINE=InnoDB;

CREATE TABLE dokter (
  id_dokter   VARCHAR(10)  PRIMARY KEY,
  nama_dokter VARCHAR(100) NOT NULL,
  spesialis   VARCHAR(50)  NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kunjungan (
  id_kunjungan  VARCHAR(10)  PRIMARY KEY,
  id_pasien     VARCHAR(10)  NOT NULL,
  id_dokter     VARCHAR(10)  NOT NULL,
  tgl_kunjungan DATE         NOT NULL,
  diagnosa      VARCHAR(100) NOT NULL,
  biaya         DECIMAL(12,0) NOT NULL,
  CONSTRAINT fk_kunj_pasien FOREIGN KEY (id_pasien) REFERENCES pasien(id_pasien),
  CONSTRAINT fk_kunj_dokter FOREIGN KEY (id_dokter) REFERENCES dokter(id_dokter)
) ENGINE=InnoDB;

INSERT INTO pasien VALUES
('P001','Budi Santoso','1985-04-12','L','Jl. Pahlawan 10'),
('P002','Ani Suryani','1958-06-03','P','Jl. Melati 5'),
('P003','Raka Aditya','2019-09-21','L','Jl. Kenanga 12'),
('P004','Sri Wahyuni','1962-01-15','P','Jl. Mawar 7'),
('P005','Kevin Halim','1995-03-30','L','Jl. Anggrek 3'),
('P006','Putri Ayu','2021-07-08','P','Jl. Dahlia 9');

INSERT INTO dokter VALUES
('D001','dr. Arif Hidayat','Umum'),
('D002','dr. Sinta Wulandari, Sp.A','Anak'),
('D003','dr. Teguh Prakoso, Sp.PD','Penyakit Dalam'),
('D004','dr. Laras Ayu, Sp.KK','Kulit');

INSERT INTO kunjungan VALUES
('K001','P001','D001','2026-02-10','ISPA',100000),
('K002','P002','D003','2026-03-12','Diabetes Melitus',400000),
('K003','P001','D003','2026-05-18','Hipertensi',350000),
('K004','P004','D003','2026-07-09','Gastritis',350000),
('K005','P001','D003','2026-08-22','Hipertensi',400000),
('K006','P003','D002','2026-09-14','Demam',200000),
('K007','P001','D001','2026-10-05','ISPA',150000),
('K008','P005','D001','2026-10-12','ISPA',150000),
('K009','P006','D002','2026-10-19','Demam',200000),
('K010','P002','D003','2026-10-21','Hipertensi',400000),
('K011','P004','D003','2026-10-28','Diabetes Melitus',350000);
