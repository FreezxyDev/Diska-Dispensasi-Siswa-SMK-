# DISKA - Sistem Dispensasi Siswa SMK

DISKA adalah aplikasi berbasis Laravel untuk mengelola pengajuan izin, sakit, dan dispensasi siswa SMK. Aplikasi ini menyediakan alur persetujuan bertingkat antara guru wali kelas dan kesiswaan, serta dashboard untuk admin.

## Fitur

- Pengajuan izin, sakit, dan dispensasi oleh siswa
- Persetujuan dan penolakan oleh guru wali kelas
- Persetujuan dan penolakan oleh guru kesiswaan
- Unggah surat pendukung
- Ekspor pengajuan izin dan surat dalam format PDF
- Import dan export data siswa serta guru
- Autentikasi terpisah untuk admin, guru, dan siswa
- Antarmuka progresif (PWA) dengan halaman offline

## Teknologi

- PHP 8.2+
- Laravel 12
- Vite 7
- Tailwind CSS 4
- SQLite atau MySQL
- Laravel DOMPDF
- Laravel Excel

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- Ekstensi PHP yang diperlukan Laravel
- Laragon, XAMPP, atau lingkungan web PHP lainnya

## Instalasi

1. Masuk ke direktori proyek:

```bash
cd D:\laragon\www\Dispen-App
```

2. Salin file konfigurasi lingkungan:

```bash
copy .env.example .env
```

3. Instal dependensi PHP dan JavaScript:

```bash
composer install
npm install
```

4. Buat application key:

```bash
php artisan key:generate
```

5. Konfigurasikan database pada file `.env`.

Untuk pengembangan cepat dengan SQLite:

```bash
type nul > database\database.sqlite
```

Kemudian pastikan konfigurasi `.env` berisi:

```env
DB_CONNECTION=sqlite
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

6. Jalankan migrasi dan bangun aset:

```bash
php artisan migrate
npm run build
```

7. Jalankan aplikasi:

```bash
composer run dev
```

Aplikasi dapat diakses melalui alamat yang ditampilkan Laravel, biasanya `http://127.0.0.1:8000`.

## Konfigurasi Basis Data

Contoh konfigurasi MySQL pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=diska
DB_USERNAME=root
DB_PASSWORD=
```

Setelah database dibuat, jalankan kembali:

```bash
php artisan migrate
```

## Penggunaan

- Halaman utama: `/`
- Login admin: `/login`
- Login guru: `/login-guru`
- Login siswa: `/login-siswa`
- Dashboard admin: `/admin/dashboard`
- Pengajuan siswa: `/siswa/izin/create`
- Persetujuan guru: `/guru/izin`

## Pengujian

Jalankan seluruh pengujian aplikasi dengan:

```bash
php artisan test
```

## Perintah Pengembangan

- Menjalankan server, queue, dan Vite sekaligus:

```bash
composer run dev
```

- Membentuk aset produksi:

```bash
npm run build
```

- Memperbaiki format kode PHP:

```bash
vendor\bin\pint
```
