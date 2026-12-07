# Lost & Found Gunadarma

Aplikasi berbasis web untuk pengelolaan barang hilang dan barang temuan di lingkungan Universitas Gunadarma. Sistem ini menghubungkan proses pencatatan barang temuan, pelaporan kehilangan, validasi oleh Admin, pengajuan klaim oleh Pelapor, hingga penyerahan barang kepada pemiliknya.

## Fitur Aplikasi

### 1. Super Admin
- Melihat dashboard lintas kampus.
- Mengelola data kampus.
- Membuat, memperbarui, serta mengaktifkan atau menonaktifkan akun Admin.
- Melihat riwayat aktivitas sistem.

### 2. Admin
- Mengelola akun Satpam pada kampusnya.
- Memeriksa dan memvalidasi barang temuan.
- Mengelola laporan kehilangan serta percakapan dengan Pelapor.
- Memeriksa dan memproses pengajuan klaim.
- Mengelola proses dan riwayat penyerahan barang.
- Melihat riwayat pengelolaan.

### 3. Satpam
- Mencatat barang temuan.
- Mengelola data dan foto barang temuan.
- Melihat riwayat penerimaan barang.

### 4. Pelapor
- Melihat informasi barang temuan yang dipublikasikan.
- Membuat dan mengelola laporan kehilangan.
- Berkomunikasi dengan Admin melalui percakapan pada laporan.
- Mengajukan klaim barang dan mengirim bukti yang diminta.
- Memantau status laporan dan klaim serta melihat riwayat klaim.

## Teknologi

| Komponen | Teknologi / Versi |
|---|---|
| Bahasa pemrograman backend | PHP `^8.3` |
| Framework backend | Laravel `^13.17` |
| Database | MySQL / MariaDB |
| Antarmuka | Blade, HTML, CSS, JavaScript |
| CSS Framework | Tailwind CSS 4 |
| Build tool | Vite 8 |
| Dependensi PHP | Composer |
| Dependensi frontend | Node.js dan npm |

Versi dependensi yang lebih rinci dapat dilihat pada `composer.json` dan `package.json`.

## Persyaratan

Siapkan perangkat lunak berikut:

- PHP 8.3 atau lebih baru beserta ekstensi PHP yang dibutuhkan Laravel.
- Composer 2.
- Node.js dan npm.
- MySQL atau MariaDB.
- Git.
- XAMPP disarankan untuk lingkungan pengembangan lokal Windows.

Pastikan layanan MySQL/MariaDB aktif sebelum menjalankan migrasi database.

## Instalasi Lokal (Windows / XAMPP)

### 1. Clone repository

```bash
git clone https://github.com/rahmathr/lost-and-found-gunadarma.git
cd lost-and-found-gunadarma
```

### 2. Instal dependensi PHP

```bash
composer install
```

### 3. Siapkan file environment

Jalankan melalui PowerShell:

```powershell
Copy-Item .env.example .env
```

Buka file `.env`, lalu sesuaikan sekurang-kurangnya nilai aplikasi dan database. Contoh konfigurasi lokal:

```env
APP_NAME="Lost & Found Gunadarma"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lost_and_found_gunadarma
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama pengguna dan kata sandi database dengan konfigurasi lokal masing-masing. Jangan menggunakan konfigurasi `APP_DEBUG=true` pada lingkungan produksi.

### 4. Buat application key

```bash
php artisan key:generate
```

### 5. Buat database

Melalui phpMyAdmin atau klien SQL, buat database kosong:

```sql
CREATE DATABASE lost_and_found_gunadarma;
```

Pastikan nama database sesuai dengan nilai `DB_DATABASE` pada file `.env`.

### 6. Jalankan migrasi

```bash
php artisan migrate
```

Migrasi akan membentuk struktur tabel aplikasi. Perintah ini tidak membuat akun Super Admin, Admin, Satpam, maupun Pelapor secara otomatis.

Seeder utama saat ini hanya memanggil `KampusSeeder` untuk data dasar kampus. Tidak tersedia akun demo atau password bawaan. Pembuatan akun awal dengan hak Super Admin harus dilakukan melalui prosedur provisioning yang aman dan diotorisasi; jangan menambahkan akun dengan password tetap ke source code atau repository.

### 7. Instal dependensi frontend

```bash
npm install
```

### 8. Build asset frontend

```bash
npm run build
```

### 9. Siapkan penyimpanan file

Aplikasi menggunakan konfigurasi filesystem Laravel. Buat symbolic link storage jika diperlukan untuk mengakses file publik:

```bash
php artisan storage:link
```

### 10. Jalankan aplikasi

```bash
php artisan serve
```

Buka alamat berikut pada browser:

```text
http://127.0.0.1:8000
```

## Konfigurasi Email dan Verifikasi Pelapor

Pendaftaran Pelapor menerima alamat Gmail (`@gmail.com`) dan memerlukan verifikasi kode OTP enam digit. Kode verifikasi berlaku selama 10 menit. Pengiriman email menggunakan konfigurasi mail Laravel.

Untuk menggunakan SMTP, atur nilai berikut pada file `.env` sesuai penyedia email:

```env
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"
```

Nilai SMTP berbeda untuk setiap penyedia layanan. Jangan memasukkan kredensial email atau password SMTP ke dalam source code maupun repository. Pada konfigurasi contoh, `MAIL_MAILER=log`; email tidak dikirim melalui SMTP sampai konfigurasi mail diubah.

## Ketentuan Akun dan Akses

- Sistem memiliki empat role: Super Admin, Admin, Satpam, dan Pelapor.
- Admin dan Satpam dibuat oleh role yang berwenang melalui pengelolaan akun di dalam aplikasi.
- Akun internal menggunakan alamat email dengan domain resmi `gunadarma.ac.id`.
- Pendaftaran mandiri hanya untuk Pelapor dan menggunakan Gmail serta verifikasi OTP.
- Alamat email harus unik di seluruh jenis akun.
- Akun Admin dan Satpam dapat diaktifkan atau dinonaktifkan. Riwayat aktivitas tetap dipertahankan.
- Hak akses halaman dan data dibatasi berdasarkan role serta cakupan kampus.

## Pengujian

Jalankan seluruh pengujian aplikasi dengan:

```bash
php artisan test
```

Untuk melihat daftar route yang terdaftar:

```bash
php artisan route:list
```

## Perintah Pengembangan

Build ulang asset frontend:

```bash
npm run build
```

Menjalankan Vite dalam mode pengembangan:

```bash
npm run dev
```

Membersihkan cache konfigurasi Laravel jika perubahan konfigurasi environment belum terbaca:

```bash
php artisan config:clear
```

## Keamanan dan Backup

- Jangan mengunggah file `.env`, kredensial, API key, atau password ke repository.
- Jangan mengunggah backup database, data pribadi pengguna, maupun file unggahan pengguna.
- Gunakan password yang kuat dan jaga kerahasiaan akun.
- Jangan menggunakan akun demo atau password default.
- Jangan menjalankan perintah reset database pada database yang berisi data penting.
- Buat dan verifikasi backup database serta file storage sebelum perubahan yang berisiko.
- Gunakan `APP_DEBUG=false` dan konfigurasi yang sesuai untuk lingkungan produksi.
- Pastikan konfigurasi SMTP dan database produksi disimpan sebagai environment variable yang aman.

## Struktur Role

| Role | Tanggung jawab utama |
|---|---|
| Super Admin | Pengelolaan kampus dan akun Admin lintas kampus |
| Admin | Pengelolaan operasional barang hilang dan temuan pada kampusnya |
| Satpam | Pencatatan serta pengelolaan barang temuan |
| Pelapor | Pelaporan kehilangan, komunikasi, dan pengajuan klaim |

## Pengembang

**Lost & Found Gunadarma**

Proyek aplikasi web untuk mendukung pengelolaan barang hilang dan barang temuan di lingkungan Universitas Gunadarma.
