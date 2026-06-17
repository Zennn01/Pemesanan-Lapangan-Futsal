# ilustrasi.md

# Ilustrasi Sistem Pemesanan Lapangan Futsal

## Gaya Tampilan
Tampilan dibuat sederhana, modern, dan mudah dipakai. Warna boleh memakai nuansa gelap/netral dengan aksen hijau atau warna sporty. Sistem harus nyaman dibuka dari HP pelanggan dan laptop/komputer kasir.

## Halaman Home
Isi halaman:
- Nama tempat futsal.
- Deskripsi singkat.
- Fasilitas dan harga.
- Tombol Lihat Jadwal.
- Tombol WhatsApp Business.
- Tombol Instagram.
- Tombol Lokasi/Map.
- Informasi bahwa pelanggan bisa booking lewat website atau scan QR di lokasi.

Contoh:
```text
[Nama Futsal]
Booking lapangan futsal lebih mudah dan rapi.

[Lihat Jadwal] [WhatsApp Admin] [Instagram] [Lokasi]
```

## Halaman Jadwal
Menampilkan jadwal 3 hari ke depan:
- Hari Ini
- Besok
- Lusa

Aturan tampilan:
- Jam kosong bisa diklik.
- Jam sudah dibooking dibuat abu-abu.
- Jam abu-abu tidak bisa dipilih.
- Setelah memilih jam, pelanggan lanjut booking.

Contoh:
```text
[Hari Ini] [Besok] [Lusa]

08.00 - 09.00  Tersedia
09.00 - 10.00  Sudah Dibooking (abu-abu)
10.00 - 11.00  Tersedia
13.00 - 14.00  Sudah Dibooking (abu-abu)

[Lanjut Booking]
```

## Halaman Booking
Isi form:
- Nama pemesan.
- Nomor WhatsApp.
- Tanggal.
- Jam.
- Pilihan lapangan.

Tanggal dan jam mengikuti pilihan dari halaman jadwal.

Contoh:
```text
Form Booking
Nama: [....]
WhatsApp: [....]
Tanggal: Hari Ini
Jam: 10.00 - 11.00
Lapangan: Lapangan A

[Lanjut Pembayaran]
```

## Halaman Pembayaran
Halaman ini menjelaskan bahwa booking belum aktif sebelum pembayaran berhasil.

Isi:
- Ringkasan booking.
- Total pembayaran.
- Pilihan pembayaran.
- Tombol bayar.

Contoh:
```text
Pembayaran
Lapangan A - Hari Ini - 10.00
Total: Rp xxx.xxx

[QRIS] [Virtual Account] [E-Wallet] [Bayar Kasir]

Booking aktif setelah pembayaran berhasil.
```

## Halaman Bukti Booking
Muncul hanya setelah pembayaran berhasil.

Isi:
- Kode booking.
- QR/kode bukti booking.
- Nama.
- Lapangan.
- Tanggal dan jam.
- Status Booking Aktif.

Contoh:
```text
Booking Berhasil
Kode: BK-FUTSAL-0001
[QR Booking]
Tunjukkan bukti ini ke penjaga lapangan.
```

## Dashboard Admin / Kasir
Dashboard digunakan oleh admin/penjaga di komputer atau laptop kasir.

Isi:
- Ringkasan booking hari ini.
- Jumlah booking aktif.
- Jumlah menunggu pembayaran.
- Jumlah dibatalkan.
- Tabel daftar booking.
- Tombol cek bukti booking.
- Tombol batalkan/selesai.

Contoh:
```text
Dashboard Admin
Booking Aktif Hari Ini: 8
Menunggu Pembayaran: 2
Dibatalkan: 1

Nama | Lapangan | Tanggal | Jam | Bayar | Status | Aksi
```

## Alur Utama
```text
Pelanggan buka website / scan QR
↓
Lihat jadwal 3 hari
↓
Pilih jam kosong
↓
Isi form booking
↓
Bayar
↓
Jika pembayaran berhasil, booking aktif
↓
Bukti booking muncul
↓
Admin mengecek bukti di dashboard
```

Jika pembayaran gagal, booking tidak aktif dan jadwal tetap bisa dipilih pelanggan lain.
