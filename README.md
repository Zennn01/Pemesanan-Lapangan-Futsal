# Booking Lapangan Futsal

Booking Lapangan Futsal adalah aplikasi web berbasis Laravel untuk membantu pelanggan melihat jadwal kosong, melakukan booking lapangan, memilih metode pembayaran, dan mendapatkan bukti booking. Projek ini menggunakan Laravel 13 sebagai framework utama dan MySQL sebagai database.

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
- MySQL
- Vite
- Tailwind CSS

## Kebutuhan Sistem

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL Server
- MySQL extension untuk PHP

## Cara Install

Clone repository:

```bash
git clone https://github.com/Zennn01/Pemesanan-Lapangan-Futsal.git
cd Pemesanan-Lapangan-Futsal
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

Konfigurasi database MySQL di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pemesanan_futsal
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan MySQL server sudah berjalan dan database `pemesanan_futsal` sudah dibuat.

Generate application key:

```bash
php artisan key:generate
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

Project ini menggunakan **MySQL** sebagai database. Pastikan MySQL Server sudah terinstall dan berjalan sebelum menjalankan migration. Anda dapat mengubah konfigurasi database di file `.env` sesuai dengan setting MySQL Anda (host, port, username, password, dan nama database).
