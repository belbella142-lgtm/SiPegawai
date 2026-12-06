-- SiPegawai: skema + data awal (REKONSTRUKSI; ganti dengan skrip dari dokumen latihan jika ada)
CREATE DATABASE IF NOT EXISTS db_kepegawaian CHARACTER SET utf8mb4;
USE db_kepegawaian;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS penugasan; DROP TABLE IF EXISTS proyek;
DROP TABLE IF EXISTS pegawai;   DROP TABLE IF EXISTS departemen;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE departemen(
  id_dept VARCHAR(5) PRIMARY KEY, nama_dept VARCHAR(50) NOT NULL, lokasi VARCHAR(50));
CREATE TABLE pegawai(
  id_pegawai VARCHAR(5) PRIMARY KEY, nama VARCHAR(50) NOT NULL, jabatan VARCHAR(50),
  gaji DECIMAL(12,0) NOT NULL, id_dept VARCHAR(5) NOT NULL, id_atasan VARCHAR(5) NULL,
  FOREIGN KEY (id_dept) REFERENCES departemen(id_dept),
  FOREIGN KEY (id_atasan) REFERENCES pegawai(id_pegawai));
CREATE TABLE proyek(
  id_proyek VARCHAR(5) PRIMARY KEY, nama_proyek VARCHAR(60) NOT NULL,
  id_dept VARCHAR(5) NOT NULL, anggaran DECIMAL(14,0) NOT NULL,
  FOREIGN KEY (id_dept) REFERENCES departemen(id_dept));
CREATE TABLE penugasan(
  id_pegawai VARCHAR(5), id_proyek VARCHAR(5), jam_kerja INT NOT NULL,
  PRIMARY KEY (id_pegawai,id_proyek),
  FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai),
  FOREIGN KEY (id_proyek) REFERENCES proyek(id_proyek));

INSERT INTO departemen VALUES
('D01','Teknologi Informasi','Gedung A'),('D02','Keuangan','Gedung B'),
('D03','Pemasaran','Gedung B'),('D04','Hukum','Gedung C');

-- gaji = nilai SEBELUM kenaikan 10% departemen TI
INSERT INTO pegawai VALUES
('E001','Hartono','Direktur','25000000','D01',NULL),
('E002','Wulan','Manajer TI','15000000','D01','E001'),
('E003','Yusuf','Manajer Keuangan','14000000','D02','E001'),
('E004','Rudi','Programmer','9000000','D01','E002'),
('E005','Sari','Programmer','8500000','D01','E002'),
('E006','Doni','Analis Sistem','16000000','D01','E002'),
('E007','Indah','Akuntan','7500000','D02','E003'),
('E008','Bima','Staf Pemasaran','6000000','D03','E001');

INSERT INTO proyek VALUES
('PR01','Sistem Akademik','D01',150000000),('PR02','Aplikasi Mobile','D01',100000000),
('PR03','Audit Internal','D02',60000000),('PR04','Kampanye Digital','D03',45000000);

INSERT INTO penugasan VALUES
('E002','PR01',120),('E004','PR01',200),('E004','PR02',150),('E004','PR03',40),
('E005','PR02',160),('E006','PR01',100),('E006','PR02',90),
('E007','PR03',110),('E008','PR04',130);
