# Booking Lapangan Futsal

Booking Lapangan Futsal adalah aplikasi web berbasis Laravel untuk membantu pelanggan melihat jadwal kosong, melakukan booking lapangan, memilih metode pembayaran, dan mendapatkan bukti booking. Project ini juga menyediakan halaman admin sederhana untuk memantau dan mengelola data booking.

## Tampilan Home

![Tampilan Home Booking Lapangan Futsal](docs/screenshots/home.png)

## Fitur

- Halaman home dengan informasi fasilitas, harga, jam operasional, dan kontak admin.
- Jadwal lapangan untuk 3 hari ke depan.
- Pilihan lapangan A dan B.
- Form booking berdasarkan slot jadwal yang masih tersedia.
- Validasi durasi booking agar tidak melewati jam operasional.
- Pencegahan bentrok jadwal dengan booking aktif.
- Pilihan metode pembayaran: QRIS, Virtual Account, E-Wallet, dan Bayar Kasir.
- Bukti booking setelah pembayaran berhasil.
- Halaman admin untuk melihat detail booking, membatalkan booking, dan menyelesaikan booking.

## Teknologi

- PHP 8.3
- Laravel 13
- SQLite
- Vite
- Tailwind CSS

## Kebutuhan Sistem

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- SQLite extension untuk PHP

## Cara Install

Clone repository:

```bash
git clone <url-repository>
cd Booking-Lapangan
```

Install dependency PHP:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

Salin file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Buat file database SQLite:

```bash
touch database/database.sqlite
```

Jalankan migration:

```bash
php artisan migrate
```

Build asset frontend:

```bash
npm run build
```

## Cara Menjalankan

Jalankan server Laravel:

```bash
php artisan serve
```

Untuk mode development frontend, jalankan Vite di terminal lain:

```bash
npm run dev
```

Buka aplikasi di browser:

```text
http://127.0.0.1:8000
```

## Shortcut Setup

Project ini juga menyediakan script setup dari Composer:

```bash
composer run setup
```

Script tersebut akan menginstall dependency, menyiapkan `.env`, generate key, menjalankan migration, menginstall dependency npm, dan build asset.

## Halaman Penting

- `/` - Halaman home
- `/jadwal` - Jadwal lapangan
- `/booking` - Form booking
- `/pembayaran/{booking}` - Pembayaran booking
- `/bukti-booking/{booking}` - Bukti booking
- `/admin/bookings` - Daftar booking admin

## Catatan

Default database menggunakan SQLite sesuai konfigurasi `.env.example`. Jika ingin memakai MySQL atau database lain, ubah konfigurasi `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada file `.env`.
