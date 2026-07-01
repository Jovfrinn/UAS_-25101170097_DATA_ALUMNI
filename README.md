# 🎓 Sistem Informasi Data Alumni (PHP Native - MVC)

[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D%208.0-777bb4.svg?style=flat-flat&logo=php)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-MIT-blue.svg)](https://opensource.org/licenses/MIT)
[![Database](https://img.shields.io/badge/Database-MySQL-orange.svg?logo=mysql)](https://www.mysql.com/)

Aplikasi web manajemen dan pelaporan data alumni yang dibangun menggunakan **PHP Native** berarsitektur **MVC (Model-View-Controller)** murni. Didesain secara premium, responsif dengan Sidebar Dashboard modern berbasis Bootstrap 5, serta bebas dari dependency eksternal/composer.

---

## 🚀 Fitur Utama

1. **Dashboard Statistik**:
   - Visualisasi ringkasan data lewat 4 card indikator: *Total Anggota*, *Total Bekerja*, *Total Tidak Bekerja*, dan *Baru Bulan Ini*.
   - Daftar 5 data alumni terdaftar paling baru.

2. **Manajemen Alumni (CRUD & Validasi)**:
   - Pengelolaan data alumni lengkap dengan fitur pencarian.
   - Pembedaan hak akses: Hanya level **Admin** yang dapat melakukan aksi Tambah, Edit, dan Hapus (CRUD). Akun level **User** hanya memiliki hak akses *read-only* (membaca data).
   - Validasi data sisi server (Server-side validation) seperti format email dan NIM unik.
   - Kolom status alumni terstandardisasi menggunakan ENUM database (`bekerja` dan `tidak bekerja`).

3. **Inisial Avatar Dinamis (UI-Avatars Fallback)**:
   - Jika alumni belum mengunggah foto profil, sistem akan otomatis men-generate avatar inisial (misal: nama *"Jovfrin Joiner"* otomatis memunculkan avatar *"JJ"*) dengan warna latar belakang acak yang kontras.

4. **Pagination Efisien**:
   - Pembatasan tampilan tabel utama dan pratinjau laporan maksimal **7 data per halaman** untuk kecepatan performa dan kenyamanan pengguna.
   - Navigasi halaman yang cerdas (pagination bar) yang tetap mempertahankan parameter pencarian atau filter yang sedang aktif.

5. **Menu Laporan & Multi-Filter (`/laporan.php`)**:
   - Saringan data multi-parameter: *Status Alumni*, *Jurusan*, *Tahun Lulus*, serta pencarian kata kunci secara dinamis.
   - Ekspor data laporan sesuai filter aktif ke dalam format:
     - **PDF**: Hasil cetak rapi menggunakan generator PDF PHP Native (`SimplePDF.php`).
     - **Excel (CSV)**: Hasil ekspor format `.csv` kompatibel Microsoft Excel dengan instruksi pemisah `sep=,` dan UTF-8 BOM, **bebas dari semua pesan peringatan / warning kecocokan format**.

---

## 📂 Struktur Direktori

```text
UAS-ALUMNI_JOVFRIN/
├── config/             # Konfigurasi Koneksi Database (Database.php & config.php)
├── core/               # Kelas Dasar Sistem (Controller, Model, Auth/Session)
├── controller/         # Logika Aplikasi (AuthController, AlumniController)
├── model/              # Model Logika & Kueri SQL (User, Alumni)
├── view/               # Berkas Tampilan HTML/PHP (auth/, alumni/, layout/)
├── lib/                # Library Native (SimplePDF, ExcelExporter)
├── public/             # Entry Point Utama (index.php, laporan.php, uploads/, assets/)
└── database.sql        # Skema & Inisialisasi Database + Seed Dummy Data
```

---

## 🔧 Panduan Instalasi & Menjalankan Aplikasi

Aplikasi ini dapat dijalankan menggunakan XAMPP/Laragon, maupun langsung menggunakan web server bawaan PHP dari terminal lokal (khusus Mac OS / Linux).

### Langkah 1: Persiapan Database
1. Buat database baru bernama `db_alumni` di MySQL Anda.
2. Impor berkas database.sql ke dalam database tersebut:
   ```bash
   mysql -u root -p db_alumni < database.sql
   ```

### Langkah 2: Konfigurasi Kredensial
Buka berkas config/config.php dan sesuaikan kredensial koneksi database Anda:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_alumni');
define('DB_USER', 'root'); // Username database Anda
define('DB_PASS', '');     // Password database Anda
```

### Langkah 3: Menjalankan Aplikasi

#### Opsi A: Menggunakan Web Server PHP Terminal (Direkomendasikan untuk Mac/Linux)
1. Buka Terminal pada direktori root project ini.
2. Jalankan perintah server built-in PHP berikut:
   ```bash
   php -S localhost:8000
   ```
3. Buka browser dan akses alamat berikut: **`http://localhost:8000/public/`**

#### Opsi B: Menggunakan XAMPP / Laragon
1. Pindahkan seluruh folder project ini ke dalam direktori `htdocs` (XAMPP) atau `www` (Laragon).
2. Sesuaikan konstanta `BASE_URL` di config/config.php menjadi:
   ```php
   define('BASE_URL', 'http://localhost/UAS-ALUMNI_JOVFRIN/public/');
   ```
3. Akses via browser pada: `http://localhost/UAS-ALUMNI_JOVFRIN/public/`

---

## 🔑 Kredensial Login Default

Sistem menyediakan akun administrator default untuk mempermudah pengujian awal fitur CRUD:
* **Username**: `admin`
* **Password**: `admin123`

*(Anda juga dapat melakukan registrasi akun baru langsung melalui tautan pendaftaran di halaman login).*

---

## 🛡️ Aspek Keamanan & Kualitas Kode

- **SQL Injection Prevention**: Seluruh interaksi database diproses melalui *prepared statements* menggunakan pustaka PDO.
- **Cross-Site Scripting (XSS) Prevention**: Seluruh variabel data yang ditampilkan ke browser dibungkus menggunakan fungsi `htmlspecialchars()` guna mencegah eksekusi skrip ilegal.
- **Auto-Migration Database**: Sistem memiliki pendeteksi versi kolom status database. Apabila ada pembaruan pada kolom status, database akan dimigrasi secara otomatis pada saat halaman web pertama kali dimuat di browser tanpa perlu menjalankan migrasi manual.
