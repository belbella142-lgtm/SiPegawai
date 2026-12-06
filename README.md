 SiPegawai – Sistem Kepegawaian dan Proyek

 1. Tentang Project

SiPegawai merupakan aplikasi web sederhana untuk mengelola data pegawai, departemen, struktur organisasi, proyek, penugasan, dan penyesuaian gaji.

Project ini dibuat menggunakan PHP dan MySQL, dengan skrip Python untuk membantu pengujian query. Aplikasi dikembangkan sebagai bagian dari tugas kelompok dan telah berhasil dijalankan serta didemonstrasikan.

 2. Tujuan Project

Tujuan pembuatan aplikasi SiPegawai adalah membantu proses pengelolaan informasi kepegawaian dan proyek agar lebih terstruktur, efektif, dan mudah dikelola melalui aplikasi berbasis web.

 3. Teknologi yang Digunakan

- PHP
- MySQL / MariaDB
- Python (pengujian query dengan `mysql-connector-python`)
- Bootstrap
- XAMPP sebagai lingkungan server lokal

 4. Fitur Utama

- Menampilkan struktur organisasi.
- Mengelola data pegawai.
- Menampilkan statistik gaji per departemen.
- Mengelola proyek dan penugasan pegawai.
- Menampilkan ringkasan jumlah proyek dan jam kerja.
- Melakukan pratinjau serta proses penyesuaian gaji massal.
- Menjalankan pengujian query SQL untuk soal 5a–5j.

 5. Struktur Folder

```text
SiPegawai/
├── app/
│   └── models.php
├── config/
│   └── config.php
├── database/
│   ├── 01_schema_dan_data.sql
│   └── 02_tambahan.sql
├── public/
│   └── index.php
├── tools/
│   └── cek_query.py
├── .gitignore
└── README.md
```

 6. Persiapan Database

1. Jalankan MySQL atau MariaDB, misalnya melalui XAMPP.
2. Buka phpMyAdmin melalui browser.
3. Impor file `database/01_schema_dan_data.sql`.
4. Impor file `database/02_tambahan.sql`.

> Catatan penting: File `01_schema_dan_data.sql` pada project ini memberi keterangan bahwa skema dan data awal merupakan rekonstruksi. Cocokkan kembali dengan dokumen latihan atau ketentuan tugas kelompok sebelum digunakan sebagai versi final.

 7. Konfigurasi Koneksi Database

Pengaturan koneksi database berada di `config/config.php`.

Secara default aplikasi menggunakan:

- Host: `127.0.0.1`
- Database: `db_kepegawaian`
- Username: `root`
- Password: kosong

Kredensial dapat diubah melalui environment variable `DB_HOST`, `DB_USER`, dan `DB_PASS`.

> Jangan memasukkan password asli atau kredensial pribadi ke repository publik.

 8. Cara Menjalankan Aplikasi

Dari folder project, jalankan perintah berikut:

```bash
php -S localhost:8000 -t public
```

Kemudian buka browser dan akses:

```text
http://localhost:8000
```

Jika menggunakan XAMPP, pastikan Apache dan MySQL berjalan serta sesuaikan lokasi folder project dengan konfigurasi server lokal.

 9. Menjalankan Pengujian Query

Pasang dependensi Python terlebih dahulu:

```bash
pip install mysql-connector-python
```

Kemudian jalankan:

```bash
python tools/cek_query.py
```

Skrip juga menyediakan opsi `--reset` untuk mengimpor ulang skema/data dan menjalankan skenario kenaikan gaji pengujian.

> Perhatian: Opsi `--reset` menghapus dan membuat ulang tabel sesuai skrip SQL. Jangan jalankan pada database yang berisi data penting.

 10. Video Demonstrasi

Aplikasi SiPegawai telah berhasil dijalankan dan didemonstrasikan melalui video.

Video demonstrasi dapat dilihat melalui tautan YouTube berikut:
(https://youtu.be/upBNZjmXjtw)

 11. Anggota Kelompok

Project SiPegawai dikerjakan oleh:

| No. | Nama Anggota | NIM |
|  1  | Jesica Salsa Nur Ramadhani | 25091397040 |
|  2  | Naila Husna Sabilah | 25091397044 |
|  3  | Gerald Bimo | 25091397066 |

 12. Catatan

Project SiPegawai dibuat untuk kebutuhan pembelajaran dan tugas kelompok. Aplikasi ini telah berhasil dijalankan dan didemonstrasikan.
