"""Penguji otomatis query Soal 5a-5j (pengganti manual Lampiran A).
Pakai: pip install mysql-connector-python
       python tools/cek_query.py --reset   # impor SQL, jalankan kenaikan 10% TI sekali, lalu uji
       python tools/cek_query.py           # uji saja"""
import os, sys, pathlib, mysql.connector

root = pathlib.Path(__file__).resolve().parent.parent
cfg = dict(host=os.getenv("DB_HOST", "127.0.0.1"), user=os.getenv("DB_USER", "root"),
           password=os.getenv("DB_PASS", ""))

def run_file(cur, path):
    for stmt in path.read_text(encoding="utf-8").split(";"):
        if stmt.strip():
            cur.execute(stmt)

cn = mysql.connector.connect(**cfg)
cur = cn.cursor()
if "--reset" in sys.argv:
    run_file(cur, root / "database/01_schema_dan_data.sql")
    run_file(cur, root / "database/02_tambahan.sql")
    cur.execute("UPDATE pegawai p JOIN departemen d ON p.id_dept=d.id_dept "
                "SET p.gaji=ROUND(p.gaji*1.10) WHERE d.nama_dept='Teknologi Informasi'")
    cn.commit()
    print(f"Reset selesai, kenaikan gaji TI mengubah {cur.rowcount} baris\n")
cur.execute("USE db_kepegawaian")

tests = [  # (soal, query, hasil yang diharapkan setelah kenaikan 10%)
 ("5a", "SELECT p.nama, IFNULL(a.nama,'-') FROM pegawai p LEFT JOIN pegawai a ON p.id_atasan=a.id_pegawai WHERE p.nama IN ('Hartono','Rudi') ORDER BY p.nama",
        [("Hartono", "-"), ("Rudi", "Wulan")]),
 ("5c", "SELECT d.nama_dept FROM departemen d LEFT JOIN pegawai p ON d.id_dept=p.id_dept WHERE p.id_pegawai IS NULL", [("Hukum",)]),
 ("5e", "SELECT nama, gaji FROM pegawai WHERE id_dept='D01' ORDER BY nama",
        [("Doni", 17600000), ("Hartono", 27500000), ("Rudi", 9900000), ("Sari", 9350000), ("Wulan", 16500000)]),
 ("5f", "SELECT a.nama,COUNT(b.id_pegawai) FROM pegawai a JOIN pegawai b ON b.id_atasan=a.id_pegawai GROUP BY a.id_pegawai,a.nama HAVING COUNT(b.id_pegawai)>=3 ORDER BY a.nama",
        [("Hartono", 3), ("Wulan", 3)]),
 ("5g", "SELECT p.nama FROM pegawai p LEFT JOIN penugasan pn ON p.id_pegawai=pn.id_pegawai WHERE pn.id_proyek IS NULL ORDER BY p.nama", [("Hartono",), ("Yusuf",)]),
 ("5i", "SELECT p.nama FROM pegawai p JOIN penugasan pn ON p.id_pegawai=pn.id_pegawai GROUP BY p.id_pegawai,p.nama HAVING COUNT(*)>2", [("Rudi",)]),
 ("5j", "SELECT p.nama FROM pegawai p JOIN pegawai a ON p.id_atasan=a.id_pegawai WHERE p.gaji>a.gaji", [("Doni",)]),
]
ok = True
for soal, sql, exp in tests:
    cur.execute(sql)
    got = [tuple(int(v) if hasattr(v, "to_integral_value") else v for v in r) for r in cur.fetchall()]
    good = got == exp
    ok &= good
    print(f"[{'OK   ' if good else 'GAGAL'}] {soal}: {got}" + ("" if good else f"  (diharapkan {exp})"))
print("\nSEMUA SESUAI" if ok else "\nADA YANG TIDAK SESUAI")
sys.exit(0 if ok else 1)
