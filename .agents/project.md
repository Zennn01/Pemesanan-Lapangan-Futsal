# project.md

# Project: Sistem Pemesanan Lapangan Futsal Berbasis Web

## Gambaran Umum
Project ini adalah sistem pemesanan lapangan futsal berbasis web. Sistem dibuat untuk tempat futsal yang masih menerima booking secara manual lewat WhatsApp, telepon, atau catatan admin. Sistem membantu pelanggan melihat jadwal kosong, memilih jam, melakukan pembayaran, dan mendapatkan bukti booking.

Admin/penjaga menggunakan dashboard untuk melihat booking, status pembayaran, jadwal lapangan, dan validasi pelanggan yang datang.

## Tujuan
- Pelanggan bisa melihat jadwal lapangan tanpa harus tanya admin dulu.
- Mengurangi salah catat dan bentrok jadwal.
- Membuat data booking lebih rapi.
- Booking hanya aktif setelah pembayaran berhasil.
- QR Code digunakan sebagai akses pemesanan di lokasi dan/atau bukti booking.
- Admin bisa mengelola booking lewat dashboard kasir.

## Konsep Akses
### 1. Dari luar lokasi
Pelanggan membuka website dari link yang ada di Google Maps, Instagram, atau WhatsApp Business. Pelanggan melihat jadwal, memilih jam, mengisi data, membayar, lalu mendapat bukti booking.

### 2. Dari lokasi futsal
Pelanggan datang langsung lalu scan QR Code di kasir/dinding. Setelah itu pelanggan masuk ke halaman pemesanan, memilih jadwal kosong, membayar, dan booking aktif setelah pembayaran berhasil.

## Aturan Utama
1. Booking tidak boleh menjadi aktif sebelum pembayaran berhasil.
2. Jam yang sudah booking aktif tampil abu-abu dan tidak bisa dipilih.
3. Jadwal hanya menampilkan 3 hari ke depan: hari ini, besok, lusa.
4. Jadwal bergeser otomatis mengikuti hari berjalan, mirip jadwal bioskop.
5. Pelanggan bisa menghubungi admin lewat WhatsApp Business atau Instagram jika bingung.
6. Admin bisa membatalkan booking yang gagal bayar atau tidak valid.
7. Bukti booking hanya muncul setelah pembayaran berhasil.

## Role Pengguna
### Pelanggan
- Melihat informasi lapangan.
- Melihat jadwal 3 hari ke depan.
- Memilih jam kosong.
- Mengisi form booking.
- Melakukan pembayaran.
- Mendapatkan bukti booking.
- Menghubungi admin lewat WA/IG.

### Admin / Penjaga / Kasir
- Login dashboard.
- Melihat daftar booking.
- Melihat status pembayaran.
- Mengatur jadwal lapangan.
- Mengecek bukti booking.
- Membatalkan booking.
- Mengubah status menjadi selesai.

## Status Booking
| Status | Keterangan |
|---|---|
| Menunggu Pembayaran | Data sudah diisi, tetapi belum aktif. |
| Pembayaran Berhasil | Pembayaran sudah selesai. |
| Booking Aktif | Jadwal resmi terkunci. |
| Selesai | Pelanggan sudah bermain. |
| Dibatalkan | Booking batal/gagal bayar. |

## Batasan
Jangan buat terlalu kompleks. Fokus pada jadwal, booking, pembayaran, bukti booking, kontak WA/IG, QR akses, dan dashboard admin. Jangan tentukan bahasa pemrograman atau framework karena stack sudah disediakan sendiri oleh pemilik project.
