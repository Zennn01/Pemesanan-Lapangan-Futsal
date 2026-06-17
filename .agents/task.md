 kosong.
- Pelanggan bisa membedakan jam tersedia dan jam yang sudah dibooking.
- Pelanggan tidak bisa memilih jam abu-abu.

## 5. Halaman Booking

Yang harus dikerjakan:

- Buat form data pemesan.
- Data minimal: nama, nomor WhatsApp, tanggal, jam, dan lapangan.
- Tanggal dan jam sebaiknya mengikuti pilihan dari halaman jadwal.
- Tampilkan ringkasan booking sebelum lanjut pembayaran.
- Buat tombol lanjut pembayaran.

Kriteria selesai:

- Pelanggan bisa mengisi data booking.
- Ringkasan booking tampil jelas.
- Data belum menjadi booking aktif sebelum pembayaran berhasil.

## 6. Halaman Pembayaran

Yang harus dikerjakan:

- Tampilkan ringkasan pemesanan.
- Tampilkan total pembayaran.
- Tampilkan metode pembayaran.
- Buat status pembayaran.
- Buat proses setelah pembayaran berhasil.

Aturan paling penting:

- Booking tidak boleh masuk sebagai booking aktif jika pembayaran belum berhasil.
- Jika pembayaran berhasil, status berubah menjadi Booking Aktif.
- Jika pembayaran gagal, booking tidak aktif.
- Jadwal baru dikunci setelah pembayaran berhasil.

Kriteria selesai:

- Sistem membedakan status Menunggu Pembayaran dan Booking Aktif.
- Booking aktif hanya muncul setelah pembayaran berhasil.
- Jam yang dibayar berhasil berubah menjadi tidak tersedia.

## 7. Halaman Bukti Booking

Yang harus dikerjakan:

- Tampilkan bukti booking setelah pembayaran berhasil.
- Tampilkan kode booking atau QR bukti booking.
- Tampilkan data booking: nama, lapangan, tanggal, jam, status.
- Beri keterangan bahwa bukti ini ditunjukkan ke penjaga saat datang.

Kriteria selesai:

- Bukti booking hanya muncul jika pembayaran berhasil.
- Bukti booking mudah dibaca oleh pelanggan dan admin.

## 8. Dashboard Admin / Kasir

Yang harus dikerjakan:

- Buat halaman dashboard admin.
- Tampilkan ringkasan booking hari ini.
- Tampilkan data booking dalam bentuk tabel.
- Tampilkan status pembayaran.
- Tampilkan status booking.
- Sediakan aksi untuk melihat detail booking.
- Sediakan aksi untuk membatalkan booking jika perlu.
- Sediakan aksi untuk mengubah status menjadi selesai.
- Sediakan fitur cek bukti booking atau QR booking secara konsep.

Kriteria selesai:

- Admin bisa melihat data booking dengan jelas.
- Admin bisa membedakan booking aktif, pending, selesai, dan dibatalkan.
- Admin bisa memvalidasi pelanggan yang datang ke lapangan.

## 9. Status dan Validasi

Buat status berikut:

- Menunggu Pembayaran
- Pembayaran Berhasil
- Booking Aktif
- Selesai
- Dibatalkan

Validasi penting:

- Jam kosong saja yang bisa dipilih.
- Jam abu-abu tidak bisa dipilih.
- Booking aktif hanya jika pembayaran berhasil.
- Jika booking aktif, jam tersebut tidak boleh dipilih pelanggan lain.
- Jika pembayaran gagal atau batal, jam tetap tersedia.

## 10. Alur yang Harus Dipastikan Berjalan

Alur pelanggan dari website:

1. Buka website.
2. Lihat jadwal.
3. Pilih tanggal 3 hari ke depan.
4. Pilih jam kosong.
5. Isi form booking.
6. Masuk pembayaran.
7. Pembayaran berhasil.
8. Booking aktif.
9. Bukti booking muncul.
10. Admin mengecek bukti booking.

Alur pelanggan dari QR lokasi:

1. Datang ke lokasi.
2. Scan QR akses pemesanan.
3. Masuk halaman booking.
4. Pilih jadwal kosong.
5. Isi data.
6. Bayar online atau kasir.
7. Booking aktif setelah pembayaran berhasil.

## 11. Pengujian yang Harus Dilakukan

Uji bagian berikut:

- Jadwal 3 hari tampil.
- Jam kosong bisa dipilih.
- Jam booked tampil abu-abu.
- Jam booked tidak bisa dipilih.
- Form booking bisa diisi.
- Booking belum aktif sebelum pembayaran.
- Booking aktif setelah pembayaran berhasil.
- Bukti booking muncul setelah pembayaran berhasil.
- Dashboard admin menampilkan data booking.
- Admin bisa mengubah status booking.

## 12. Jangan Dikerjakan Dulu

Bagian yang tidak perlu dibuat dulu kecuali diminta:

- Sistem membership lengkap.
- Sistem turnamen.
- Laporan keuangan kompleks.
- Sistem refund kompleks.
- Aplikasi mobile native.
- Fitur chat internal.
- Fitur rating/review.
- Fitur promo/voucher.

## 13. Prioritas Pengerjaan

Prioritas 1:

- Halaman Home
- Halaman Jadwal
- Form Booking
- Aturan jam kosong dan jam abu-abu

Prioritas 2:

- Halaman Pembayaran
- Status pembayaran
- Booking aktif setelah pembayaran berhasil

Prioritas 3:

- Bukti booking / QR booking
- Dashboard admin
- Validasi booking oleh admin

Prioritas 4:

- Perapian tampilan
- Responsif untuk HP dan laptop
- Detail tambahan seperti tombol WA, Instagram, dan lokasi
