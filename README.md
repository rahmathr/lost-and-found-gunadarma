# Lost & Found Gunadarma

Aplikasi berbasis web untuk membantu pengelolaan barang hilang dan barang temuan di lingkungan Universitas Gunadarma.

Lost & Found Gunadarma menyediakan sistem terpusat untuk pencatatan barang temuan, pelaporan kehilangan, validasi, pengajuan klaim, hingga proses penyerahan barang kepada pemiliknya.

## Fitur Utama

### 1. Super Admin
- Melihat dashboard lintas kampus.
- Mengelola data kampus.
- Mengelola akun Admin Kampus.
- Melihat riwayat aktivitas sistem.

### 2. Admin Kampus
- Melihat dashboard pengelolaan kampus.
- Mengelola akun Satpam.
- Memeriksa dan memvalidasi barang temuan.
- Mengelola laporan kehilangan.
- Mengelola pengajuan klaim.
- Mengelola proses penyerahan barang.
- Melihat riwayat pengelolaan.

### 3. Satpam
- Mencatat barang temuan.
- Mengelola data barang temuan.
- Melihat riwayat penerimaan barang.

### 4. Pelapor
- Melihat informasi barang temuan.
- Membuat laporan kehilangan.
- Mengajukan klaim barang.
- Memantau status laporan dan klaim.
- Melihat riwayat klaim.

## Teknologi

| Teknologi | Keterangan |
|---|---|
| PHP | 8.3 atau lebih baru |
| Laravel | 13 |
| Database | MySQL / MariaDB |
| Frontend | Blade, HTML, CSS, JavaScript |
| CSS Framework | Tailwind CSS 4 |
| Build Tool | Vite 8 |
| Package Manager PHP | Composer |
| Package Manager JavaScript | npm |

## Persyaratan Instalasi

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau lebih baru.
- Composer 2.
- Node.js dan npm.
- MySQL atau MariaDB.
- Git.
- XAMPP (disarankan untuk lingkungan pengembangan lokal Windows).

## Installation

### 1. Clone repository

```bash
git clone https://github.com/rahmathr/lost-and-found-gunadarma.git
```

Masuk ke folder proyek:

```bash
cd lost-and-found-gunadarma
```

### 2. Instal dependensi PHP

```bash
composer install
```

### 3. Buat file Environment

Salin `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Buat Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Jalankan MySQL atau MariaDB melalui XAMPP, kemudian buat database:

```sql
CREATE DATABASE lost_and_found_gunadarma;
```

Periksa konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lost_and_found_gunadarma
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi database lokal masing-masing.

### 6. Jalankan Migration

```bash
php artisan migrate
```

Migration membuat struktur tabel aplikasi. Perintah ini tidak membuat akun pengguna secara otomatis.

**Penting:** Repository ini tidak menyediakan akun demo atau password default. Jangan menjalankan seeder akun lama atau membuat akun dengan password tetap. Proses provisioning akun Super Admin pertama harus menggunakan mekanisme yang aman dan telah diotorisasi.

### 7. Instal dependensi Frontend

```bash
npm install
```

### 8. Build Asset Frontend

```bash
npm run build
```

### 9. Jalankan aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Konfigurasi Bahasa

Pengaturan bahasa aplikasi menggunakan konfigurasi Environment berikut:

```env
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID
```

## Konfigurasi Email

Aplikasi menggunakan konfigurasi mail Laravel melalui file `.env`.

Untuk pengiriman email menggunakan SMTP, sesuaikan konfigurasi berikut dengan penyedia layanan email yang digunakan:

```env
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"
```

Jangan publikasikan kredensial email atau password SMTP ke repository.

## File Storage

Aplikasi menggunakan local filesystem untuk menyimpan file unggahan.

Konfigurasi utama:

```env
FILESYSTEM_DISK=local
```

Untuk file yang dapat diakses secara publik, pastikan symbolic link storage tersedia:

```bash
php artisan storage:link
```

Jangan mengunggah file `.env`, file backup, atau file unggahan pengguna ke repository.

## Testing

Untuk menjalankan pengujian aplikasi:

```bash
php artisan test
```

Untuk memeriksa daftar route:

```bash
php artisan route:list
```

## Keamanan

- Jangan mengunggah file `.env`.
- Jangan mengunggah backup database atau data pengguna.
- Jangan memasukkan password, API key, maupun kredensial pribadi ke source code.
- Gunakan password yang kuat.
- Jangan menggunakan akun demo atau password default.
- Jangan menjalankan perintah reset database pada database yang berisi data penting.
- Buat backup database dan file storage sebelum melakukan perubahan yang berisiko.

## Struktur Role

Aplikasi memiliki empat jenis pengguna dengan hak akses berbeda:

- Super Admin
- Admin Kampus
- Satpam
- Pelapor

Setiap role memiliki akses sesuai tanggung jawabnya dalam proses pengelolaan barang hilang dan barang temuan.

## Pengembang

**Lost & Found Gunadarma**

Proyek pengembangan aplikasi web untuk pengelolaan barang hilang dan barang temuan di lingkungan Universitas Gunadarma.

---

*Dikembangkan menggunakan Laravel.*