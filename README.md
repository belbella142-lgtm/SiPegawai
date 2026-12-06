# SiPegawai – Sistem Kepegawaian dan Proyek

Aplikasi web sederhana untuk mengelola data pegawai, departemen, struktur organisasi, proyek, penugasan, dan penyesuaian gaji. Project ini dibuat menggunakan PHP dan MySQL, dengan skrip Python untuk membantu pengujian query.

## Teknologi
- PHP
- MySQL / MariaDB
- Python (pengujian query dengan `mysql-connector-python`)
- Bootstrap (tampilan antarmuka)

## Struktur Folder
```text
sipegawai/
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

## Fitur Utama
- Menampilkan struktur organisasi.
- Mengelola data pegawai.
- Menampilkan statistik gaji per departemen.
- Mengelola proyek dan penugasan pegawai.
- Menampilkan ringkasan jumlah proyek dan jam kerja.
- Melakukan pratinjau serta proses penyesuaian gaji massal.
- Menjalankan pengujian query SQL untuk soal 5a–5j.

## Persiapan Database
1. Jalankan MySQL atau MariaDB, misalnya melalui XAMPP.
2. Buka phpMyAdmin.
3. Impor `database/01_schema_dan_data.sql`.
4. Impor `database/02_tambahan.sql`.

> **Catatan penting:** File `01_schema_dan_data.sql` pada project ini memberi keterangan bahwa skema dan data awal merupakan rekonstruksi. Cocokkan kembali dengan dokumen latihan atau ketentuan tugas kelompok sebelum digunakan sebagai versi final.

## Konfigurasi Koneksi
Pengaturan koneksi berada di `config/config.php`. Secara default aplikasi menggunakan:
- Host: `127.0.0.1`
- Database: `db_kepegawaian`
- Username: `root`
- Password: kosong

Kredensial dapat diubah melalui environment variable `DB_HOST`, `DB_USER`, dan `DB_PASS`. Jangan memasukkan password asli atau kredensial pribadi ke repository publik.

## Menjalankan Aplikasi
Dari folder project, jalankan:
```bash
php -S localhost:8000 -t public
```
Kemudian buka `http://localhost:8000` di browser.

Jika menggunakan XAMPP, pastikan Apache dan MySQL berjalan dan sesuaikan lokasi folder project dengan konfigurasi server lokal.

## Menjalankan Pengujian Query
Pasang dependensi Python:
```bash
pip install mysql-connector-python
```

Kemudian jalankan:
```bash
python tools/cek_query.py
```

Skrip juga menyediakan opsi `--reset` untuk mengimpor ulang skema/data dan menjalankan skenario kenaikan gaji pengujian. **Perhatian:** opsi ini menghapus dan membuat ulang tabel sesuai skrip SQL, sehingga jangan dijalankan pada database yang berisi data penting.

## Catatan
Project ini disiapkan untuk kebutuhan pembelajaran/praktikum. Periksa kembali kesesuaian skema, data contoh, dan skenario pengujian dengan instruksi tugas sebelum dipublikasikan atau didemonstrasikan.
