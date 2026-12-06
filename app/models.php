<?php
function db(): PDO { static $c; return $c ??= new PDO(DB_DSN,DB_USER,DB_PASS,[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
function q(string $s,array $a=[]): array { $t=db()->prepare($s); $t->execute($a); return $t->fetchAll(); }
function x(string $s,array $a=[]): int  { $t=db()->prepare($s); $t->execute($a); return $t->rowCount(); }

function daftarDept(): array { return q('SELECT id_dept,nama_dept FROM departemen ORDER BY nama_dept'); }

// Soal 5a (LEFT self join + IFNULL), 5e (view), 5g (LEFT JOIN penugasan), 5i, 5j (penanda)
function pegawaiList(string $cari,string $dept): array { return q(
 "SELECT v.id_pegawai,v.nama,v.jabatan,v.nama_dept,IFNULL(a.nama,'-') AS atasan,v.gaji,
         COUNT(pn.id_proyek) AS jml_proyek, (a.gaji IS NOT NULL AND v.gaji>a.gaji) AS anomali
  FROM v_pegawai_dept v
  LEFT JOIN pegawai a ON v.id_atasan=a.id_pegawai
  LEFT JOIN penugasan pn ON v.id_pegawai=pn.id_pegawai
  WHERE (v.nama LIKE ? OR v.jabatan LIKE ?) AND (?='' OR v.id_dept=?)
  GROUP BY v.id_pegawai,v.nama,v.jabatan,v.nama_dept,v.gaji,a.nama,a.gaji
  ORDER BY v.gaji DESC",["%$cari%","%$cari%",$dept,$dept]); }

function semuaPegawai(): array { return q('SELECT id_pegawai,nama,id_atasan FROM pegawai ORDER BY nama'); }

// Soal 5b + 5c: statistik gaji per departemen, departemen kosong tetap tampil
function statDept(): array { return q(
 "SELECT d.nama_dept,COUNT(p.id_pegawai) AS jumlah_pegawai,ROUND(AVG(p.gaji)) AS rata_gaji,
         MAX(p.gaji) AS gaji_max,MIN(p.gaji) AS gaji_min
  FROM departemen d LEFT JOIN pegawai p ON d.id_dept=p.id_dept
  GROUP BY d.id_dept,d.nama_dept ORDER BY d.nama_dept"); }

// Soal 5h: jumlah proyek & anggaran termasuk 0
function proyekDept(): array { return q(
 "SELECT d.nama_dept,COUNT(pr.id_proyek) AS jumlah_proyek,IFNULL(SUM(pr.anggaran),0) AS total_anggaran
  FROM departemen d LEFT JOIN proyek pr ON d.id_dept=pr.id_dept
  GROUP BY d.id_dept,d.nama_dept ORDER BY d.nama_dept"); }

// Soal 5d: anggota tim & total jam
function timProyek(): array { return q(
 "SELECT pr.id_proyek,pr.nama_proyek,COUNT(pn.id_pegawai) AS jumlah_anggota,IFNULL(SUM(pn.jam_kerja),0) AS total_jam
  FROM proyek pr LEFT JOIN penugasan pn ON pr.id_proyek=pn.id_proyek
  GROUP BY pr.id_proyek,pr.nama_proyek ORDER BY pr.id_proyek"); }

function anggotaProyek(): array { return q(
 "SELECT pr.nama_proyek,p.id_pegawai,p.nama,pn.jam_kerja,pn.id_proyek
  FROM penugasan pn JOIN proyek pr ON pn.id_proyek=pr.id_proyek JOIN pegawai p ON pn.id_pegawai=p.id_pegawai
  ORDER BY pr.id_proyek,p.nama"); }

// Soal 5i: pegawai di lebih dari 2 proyek
function multiProyek(): array { return q(
 "SELECT p.nama,COUNT(pn.id_proyek) AS jumlah_proyek FROM pegawai p
  JOIN penugasan pn ON p.id_pegawai=pn.id_pegawai
  GROUP BY p.id_pegawai,p.nama HAVING COUNT(pn.id_proyek)>2"); }

// Soal 5f: atasan dengan minimal 3 bawahan (self join + HAVING)
function atasanBanyak(): array { return q(
 "SELECT a.nama,COUNT(b.id_pegawai) AS jumlah_bawahan FROM pegawai a
  JOIN pegawai b ON b.id_atasan=a.id_pegawai
  GROUP BY a.id_pegawai,a.nama HAVING COUNT(b.id_pegawai)>=3"); }

// Soal 5j: gaji pegawai > gaji atasan
function anomaliGaji(): array { return q(
 "SELECT p.nama,p.gaji,a.nama AS atasan,a.gaji AS gaji_atasan FROM pegawai p
  JOIN pegawai a ON p.id_atasan=a.id_pegawai WHERE p.gaji>a.gaji"); }

// Soal 5e: pratinjau & eksekusi kenaikan massal (UPDATE ... JOIN)
function pratinjauGaji(string $dept,float $pct): array { return q(
 "SELECT p.nama,p.jabatan,p.gaji AS gaji_lama,ROUND(p.gaji*(1+?/100)) AS gaji_baru
  FROM pegawai p JOIN departemen d ON p.id_dept=d.id_dept WHERE d.id_dept=? ORDER BY p.gaji DESC",[$pct,$dept]); }
function naikkanGaji(string $dept,float $pct): int { return x(
 "UPDATE pegawai p JOIN departemen d ON p.id_dept=d.id_dept
  SET p.gaji=ROUND(p.gaji*(1+?/100)) WHERE d.id_dept=?",[$pct,$dept]); }

// Soal 5a: data bagan organisasi (dibangun rekursif di PHP, tanpa subquery)
function dataBagan(): array { return q(
 "SELECT p.id_pegawai,p.nama,p.jabatan,p.gaji,p.id_atasan,IFNULL(a.nama,'-') AS atasan
  FROM pegawai p LEFT JOIN pegawai a ON p.id_atasan=a.id_pegawai ORDER BY p.gaji DESC"); }
