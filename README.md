# Sistem Presensi Mahasiswa (SiPresensi)

Aplikasi web manajemen presensi perkuliahan berbasis **Laravel 11**, **Blade**, **Tailwind CSS (Laravel Breeze)**, dan **DomPDF** untuk Tugas Projek Akhir mata kuliah **Pemrograman Web 2** — S1 Teknik Informatika, Universitas Pamulang.

---

## Identitas Proyek

| Keterangan | Detail |
| :--- | :--- |
| **Nama Aplikasi** | Sistem Presensi Mahasiswa (SiPresensi) |
| **Pembuat** | Leonardo Hardi Virgo |
| **NIM** | 231011402704 |
| **Kelas** | 07TPLP023 |
| **Program Studi** | S1 Teknik Informatika — Universitas Pamulang |
| **Mata Kuliah** | Pemrograman Web 2 (22TIF0433) |
| **Dosen Pengampu** | Jaka Sutresna, S.Kom., M.Kom. |

---

## Stack Teknologi

- **Backend:** PHP 8.2+ & Laravel 11
- **Database:** MySQL / MariaDB (kompatibel penuh dengan Laragon & XAMPP)
- **Frontend:** Laravel Blade + Tailwind CSS + Alpine.js (via Laravel Breeze — seluruh halaman, sidebar, form, dan tabel CRUD ditulis manual tanpa template admin / package CRUD generator)
- **Autentikasi & Otorisasi:** Laravel Breeze + custom `RoleMiddleware` (`admin`, `dosen`, `mahasiswa`), CSRF protection, Form Request validation, bcrypt password hashing, flash messages, serta halaman error `403` dan `404` kustom.
- **Ekspor Laporan PDF:** `barryvdh/laravel-dompdf`

---

## Fitur Utama Per Role

### 1. Admin
- **Dashboard:** Ringkasan total Mahasiswa, total Dosen, total Mata Kuliah, pengajuan izin pending, serta statistik kehadiran hari ini (`Hadir`, `Terlambat`, `Izin/Sakit`, `Alpha`).
- **CRUD Pengguna:** Tambah, cari/filter, edit, dan hapus akun Admin, Dosen, serta Mahasiswa lengkap dengan `nim_nidn` dan `kelas`.
- **CRUD Jadwal Mata Kuliah:** Tambah, filter, edit, dan hapus jadwal perkuliahan beserta dosen pengampu, hari, jam kuliah, dan batas toleransi keterlambatan (menit).
- **Rekap & Laporan PDF:** Filter presensi berdasarkan rentang tanggal, kelas, mata kuliah, dan status, lalu ekspor laporan PDF rapi lengkap dengan kop **Sistem Presensi Mahasiswa**.

### 2. Dosen
- **Dashboard:** Daftar jadwal mengajar dosen terkait, indikator jadwal hari ini, dan jumlah pengajuan izin/sakit berstatus `Pending`.
- **Monitoring & Input Alpha:** Melihat status kehadiran seluruh mahasiswa di kelas yang diampu per tanggal pertemuan. Dilengkapi tombol **Tandai Alpha** (satuan maupun massal) bagi mahasiswa yang belum presensi **setelah jadwal kuliah berakhir**.
- **Verifikasi Izin/Sakit:** Pratinjau dan unduh lampiran bukti (JPG/PNG/PDF), lalu **Setujui** atau **Tolak** dengan catatan dosen. Jika **Disetujui**, sistem otomatis membuat/memperbarui data presensi pada tabel `attendances` dengan status `Izin` atau `Sakit`.
- **Laporan PDF:** Cetak rekap kehadiran mahasiswa khusus mata kuliah yang diampu per periode.

### 3. Mahasiswa
- **Dashboard:** Menampilkan jadwal kuliah hari ini sesuai `kelas` mahasiswa, tombol cepat **Absen Masuk**, serta ringkasan statistik & persentase kehadiran pribadi.
- **Presensi Harian:** Tombol **Absen Masuk** dengan logika otomatis perbandingan waktu server (WIB):
  - `waktu_sekarang <= jam_mulai + toleransi_menit` → **`Hadir`**
  - Melewati toleransi → **`Terlambat`**
  - Presensi dibatasi unik per `(user_id, schedule_id, tanggal)`; setelah presensi tercatat, tombol otomatis berubah menjadi badge status nonaktif.
- **Pengajuan Izin/Sakit:** Form pilih jadwal kelas, jenis (`Izin`/`Sakit`), tanggal, alasan, dan unggah file bukti (`jpg, jpeg, png, pdf` maks. 2 MB ke `storage/app/public/bukti_izin`), serta tabel riwayat status & catatan dosen.
- **Riwayat Presensi:** Tabel riwayat kehadiran pribadi dengan filter tanggal, mata kuliah, dan status.

---

## Skema Database

1. **`users`** — `id`, `name`, `email` (unique), `password`, `role` (`admin`, `dosen`, `mahasiswa`), `nim_nidn` (unique), `kelas` (nullable), `timestamps`
2. **`schedules`** — `id`, `kode_mk`, `nama_mk`, `kelas`, `dosen_id` (FK `users.id`), `hari` (`Senin`–`Sabtu`), `jam_mulai`, `jam_selesai`, `toleransi_menit` (default `15`), `timestamps`
3. **`attendances`** — `id`, `user_id` (FK `users.id`), `schedule_id` (FK `schedules.id`), `tanggal`, `waktu_presensi` (nullable), `status` (`Hadir`, `Terlambat`, `Izin`, `Sakit`, `Alpha`), `keterangan` (nullable), `timestamps`, **unique(`user_id`, `schedule_id`, `tanggal`)**
4. **`leave_requests`** — `id`, `user_id` (FK `users.id`), `schedule_id` (FK `schedules.id`), `jenis_izin` (`Izin`, `Sakit`), `tanggal`, `alasan`, `bukti_file`, `status` (`Pending`, `Disetujui`, `Ditolak`), `approved_by` (FK `users.id`, nullable), `catatan_dosen` (nullable), `timestamps`

---

## Panduan Instalasi (Laragon / XAMPP)

Pastikan **PHP 8.2+**, **Composer**, **Node.js & NPM**, serta **MySQL/MariaDB** sudah aktif di Laragon atau XAMPP.

### 1. Masuk ke Direktori Proyek
```bash
cd c:\laragon\www\web_absensi
```

### 2. Instal Dependensi PHP & Frontend
```bash
composer install
npm install
npm run build
```

### 3. Konfigurasi File `.env`
Salin `.env.example` menjadi `.env` (jika belum ada), lalu buat application key:
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database MySQL pada file `.env`:
```env
APP_NAME="SiPresensi"
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_absensi
DB_USERNAME=root
DB_PASSWORD=
```

Buat database bernama `web_absensi` melalui phpMyAdmin, HeidiSQL, atau MySQL CLI:
```sql
CREATE DATABASE web_absensi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Buat Symbolic Link Storage
Agar file bukti izin/sakit di `storage/app/public/bukti_izin` dapat diakses:
```bash
php artisan storage:link
```

### 5. Jalankan Migration & Database Seeder
```bash
php artisan migrate --seed
```
*(Atau gunakan `php artisan migrate:fresh --seed` untuk mereset seluruh tabel dan mengisi ulang data dummy.)*

### 6. Jalankan Aplikasi
Menggunakan built-in server Laravel:
```bash
php artisan serve
```
Buka browser dan akses: **http://127.0.0.1:8000** (atau melalui virtual host Laragon seperti `http://web_absensi.test`).

---

## Daftar Akun Login Testing (Hasil Seeder)

Seluruh akun dummy hasil `DatabaseSeeder` menggunakan password yang sama: **`password123`**

| Role | Nama | NIM / NIDN | Kelas | Email | Password |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Admin** | Administrator SiPresensi | `ADM000001` | `-` | `admin@unpam.ac.id` | `password123` |
| **Dosen** | Jaka Sutresna, S.Kom., M.Kom. | `0415088801` | `-` | `dosen1@unpam.ac.id` | `password123` |
| **Dosen** | Dr. Siti Rahmawati, S.Kom., M.TI. | `0422098502` | `-` | `dosen2@unpam.ac.id` | `password123` |
| **Mahasiswa** | **Leonardo Hardi Virgo** | `231011402704` | `07TPLP023` | `leonardo@unpam.ac.id` | `password123` |
| **Mahasiswa** | Aulia Putri Maharani | `231011402705` | `07TPLP023` | `aulia@unpam.ac.id` | `password123` |
| **Mahasiswa** | Rizky Pratama Putra | `231011402706` | `07TPLP023` | `rizky@unpam.ac.id` | `password123` |
| **Mahasiswa** | Nadia Kusuma Dewi | `231011402707` | `07TPLP023` | `nadia@unpam.ac.id` | `password123` |
| **Mahasiswa** | Dimas Saputra Wijaya | `231011402708` | `07TPLP023` | `dimas@unpam.ac.id` | `password123` |

---

## Skenario Pengujian Cepat Setelah Seeding

1. **Login sebagai Mahasiswa (`leonardo@unpam.ac.id`):**
   - Pada Dashboard / Presensi Harian tersedia jadwal hari ini (`Pemrograman Web 2` dalam toleransi → klik **Absen Masuk** menghasilkan status **`Hadir`**, dan `Kecerdasan Buatan` melewati toleransi → klik **Absen Masuk** menghasilkan status **`Terlambat`**).
   - Coba ajukan Izin/Sakit baru dengan upload gambar JPG/PNG atau dokumen PDF (≤ 2 MB).
2. **Login sebagai Dosen (`dosen1@unpam.ac.id`):**
   - Buka **Monitoring & Alpha** untuk mata kuliah `Rekayasa Perangkat Lunak` hari ini (jadwal sudah berakhir) → uji tombol **Tandai Alpha** untuk mahasiswa yang belum presensi.
   - Buka **Verifikasi Izin/Sakit** → pratinjau/unduh lampiran bukti, lalu tekan **Setujui** untuk melihat data presensi otomatis masuk ke tabel `attendances` dengan status `Sakit`/`Izin`.
   - Buka **Laporan PDF** → klik **Export PDF**.
3. **Login sebagai Admin (`admin@unpam.ac.id`):**
   - Uji CRUD Pengguna, CRUD Jadwal Mata Kuliah, filter Rekap Presensi, dan **Export PDF**.
   - Uji proteksi role dengan mencoba membuka `/dosen/dashboard` atau `/mahasiswa/dashboard` menggunakan akun Admin (akan muncul halaman **403 Akses Ditolak**).
