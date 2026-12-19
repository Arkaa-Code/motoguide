# MotoGuide

Website panduan perawatan dan servis sepeda motor. Pengguna dapat menyimpan data motor, mencatat riwayat servis, dan mendapatkan pengingat jadwal servis berdasarkan kilometer atau waktu servis terakhir, serta membaca panduan perawatan motor.

Project ini dibuat sebagai Final Project oleh Kelompok [Nomor Kelompok], mata kuliah [Nama Mata Kuliah].

## Anggota Kelompok

| Nama | NIM | Modul CRUD |
|------|-----|------------|
| [Muhammad Wildan Arkananta] | [L200240102] | Jadwal Perawatan, plus autentikasi, layout, dashboard, dan kalkulasi pengingat |
| [Alfin Ditya Mu'izz] | [NIML200240088] | Data Motor dan Riwayat Servis |
| [Vicky Saputro] | [L200240135] | Artikel Panduan dan Kategori Panduan, plus halaman panduan dan admin |

## Fitur

- **Autentikasi**: register, login, logout. Setiap pengguna hanya dapat mengakses data motornya sendiri.
- **Dashboard**: ringkasan motor, kilometer terakhir, servis berikutnya, status perawatan, pengingat, dan riwayat servis terbaru.
- **Manajemen motor**: tambah, ubah, hapus data motor.
- **Riwayat servis**: catat tanggal, kilometer, jenis servis, komponen yang diganti, dan biaya.
- **Jadwal perawatan dan pengingat**: jadwal berdasarkan interval kilometer dan/atau bulan, dengan status **Aman**, **Segera Servis**, dan **Terlambat** beserta rekomendasi perawatan.
- **Panduan perawatan**: artikel per kategori (oli mesin, CVT, rantai dan gear, rem, ban, aki, busi, filter udara).
- **Admin**: kelola artikel, kelola kategori, dan lihat data pengguna.

### Aturan status pengingat

- Jatuh tempo = servis terakhir + interval (kilometer dan/atau bulan).
- **Terlambat**: kilometer atau tanggal jatuh tempo sudah terlewati.
- **Segera Servis**: sisa 200 km atau kurang, atau sisa 14 hari atau kurang.
- **Aman**: selain kondisi di atas. Jika jadwal memakai kilometer dan tanggal sekaligus, status mengikuti yang paling mendesak.

## Teknologi

- Laravel 12 (PHP 8.2+), arsitektur MVC, Eloquent ORM
- Blade Template dan Bootstrap 5
- MySQL
- XAMPP dan Visual Studio Code

## Cara Menjalankan (Lokal)

Persyaratan: XAMPP (PHP 8.2 atau lebih baru dan MySQL), Composer, dan Git.

1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Clone repository:
   ```bash
   git clone https://github.com/Arkaa-Code/motoguide.git
   cd motoguide
   ```
3. Pasang dependensi:
   ```bash
   composer install
   ```
4. Salin file konfigurasi, lalu buat application key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
5. Buat database kosong bernama `motoguide` lewat phpMyAdmin (`http://localhost/phpmyadmin`).
6. Pastikan pengaturan database di `.env` sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=motoguide
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. Buat tabel dan isi data awal:
   ```bash
   php artisan migrate --seed
   ```
8. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

## Akun Demo

Dibuat oleh seeder.

| Peran | Email | Password |
|-------|-------|----------|
| Admin | `admin@motoguide.test` | `password123` |

Akun pengguna biasa dapat dibuat lewat halaman **Daftar**. Akun demo ini hanya untuk pengembangan dan tidak boleh dipakai di server sungguhan.

## Struktur Singkat

- `app/Models`: model dan relasi Eloquent (`User`, `Motorcycle`, `ServiceHistory`, `MaintenanceSchedule`, `Article`, `Category`)
- `app/Http/Controllers`: controller fitur, dengan controller admin di folder `Admin`
- `app/Http/Middleware/AdminMiddleware.php`: pembatas akses khusus admin
- `database/migrations` dan `database/seeders`: struktur tabel dan data awal
- `resources/views`: tampilan Blade (layout, auth, dashboard, motor, riwayat servis, jadwal, panduan, admin)
- `routes/web.php`: seluruh route aplikasi

## Catatan

- File `.env` tidak disertakan di repository. Gunakan `.env.example` sebagai acuan.
- Zona waktu aplikasi diatur ke `Asia/Jakarta` dan bahasa ke Indonesia (`APP_LOCALE=id`).
