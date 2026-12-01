# Panduan Mengakses MotoGuide

Panduan ini mengambil versi terbaru bagian panduan dan admin dari branch `feature/panduan-admin`.
Commit tampilan terbaru saat panduan ini dibuat: `db6a368` (`tampilan baru`).

## Persiapan

Pasang kebutuhan berikut di komputer:

- Git
- PHP 8.2 atau lebih baru
- Composer

PHP harus mengaktifkan ekstensi SQLite (`pdo_sqlite`). Bootstrap dan Bootstrap Icons dimuat dari CDN, jadi koneksi internet diperlukan saat membuka web.

## Opsi 1: Clone pertama kali

Buka PowerShell atau terminal VS Code, lalu jalankan:

```powershell
git clone --branch feature/panduan-admin https://github.com/Arkaa-Code/motoguide.git
Set-Location motoguide
```

## Opsi 2: Sudah punya folder repository

Buka terminal dari folder repository dan jalankan:

```powershell
git fetch origin
git switch feature/panduan-admin
git pull origin feature/panduan-admin
```

Jika branch belum ada di komputer:

```powershell
git fetch origin
git switch --track origin/feature/panduan-admin
```

Jika ada perubahan lokal yang belum disimpan, commit atau simpan perubahan tersebut sebelum berpindah branch.

## Pasang dependensi dan siapkan database

Jalankan perintah berikut dari folder `motoguide`:

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
$appKeyLine = Get-Content .env | Where-Object { $_ -match '^APP_KEY=' } | Select-Object -First 1
if ($appKeyLine -eq 'APP_KEY=') { php artisan key:generate }
php artisan migrate --seed
```

Perintah `migrate --seed` membuat tabel, akun admin demo, kategori, dan delapan artikel panduan. Untuk pengecekan, commit yang sedang dipakai dapat dilihat dengan:

```powershell
git log -1 --oneline
```

## Jalankan web

Di terminal yang sama, jalankan:

```powershell
php artisan serve
```

Biarkan terminal tersebut tetap terbuka, lalu buka **http://127.0.0.1:8000/login**.

Login admin demo:

- Email: `admin@motoguide.test`
- Kata sandi: `password123`

Setelah login, buka **Panduan Perawatan** untuk melihat artikel, atau menu admin untuk mengelola artikel, kategori, dan melihat data pengguna. Pengguna juga dapat membuat akun melalui halaman daftar.

## Jika anggota kelompok ingin membuka dari komputer lain

Jalankan server di komputer yang menjalankan aplikasi dengan:

```powershell
php artisan serve --host=0.0.0.0 --port=8000
```

Pastikan kedua komputer memakai jaringan lokal yang sama. Cari alamat IPv4 komputer server dengan:

```powershell
ipconfig
```

Dari komputer anggota kelompok, buka `http://ALAMAT-IP-SERVER:8000/login`, misalnya `http://192.168.1.20:8000/login`. Jika Windows meminta izin firewall, izinkan akses hanya pada jaringan privat yang dipercaya.

Jangan gunakan akun demo atau server pengembangan ini untuk internet publik. Kata sandi demo hanya untuk pengecekan lokal.

## Menghentikan server

Kembali ke terminal server dan tekan **Ctrl+C**.
