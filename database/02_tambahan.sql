USE db_kepegawaian;
CREATE OR REPLACE VIEW v_pegawai_dept AS
SELECT p.id_pegawai,p.nama,p.jabatan,p.gaji,p.id_atasan,d.id_dept,d.nama_dept
FROM pegawai p JOIN departemen d ON p.id_dept=d.id_dept;
