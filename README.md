# LensaKita

Sistem Penyewaan Kamera dan Peralatan Fotografi berbasis Laravel 12 dan Tailwind CSS.

## Akses Aplikasi (Live Demo)

Jika ingin mengakses aplikasi secara langsung tanpa instalasi lokal, silakan buka tautan berikut:

- **URL Aplikasi:** https://lensakita.wasmer.app/

## Fitur Utama

- **Pelanggan:** Registrasi mandiri, masuk menggunakan kode akses, jelajahi katalog kamera & peralatan dengan cek ketersediaan stok per tanggal sewa, pengajuan sewa, serta memantau status penyewaan dan tagihan.
- **Admin:** Manajemen kategori & peralatan (termasuk unggah gambar), persetujuan pengajuan sewa, serah terima fisik alat, pencatatan pengembalian & denda keterlambatan/kerusakan, serta pencatatan pembayaran kasir.
- **Owner:** Dashboard ringkasan transaksi, pemantauan pendapatan, dan akses read-only operasional penyewaan.

## Menjalankan Secara Lokal

1. Clone repository ini dan masuk ke direktori proyek:
   ```bash
   git clone https://github.com/Andritanu/lensakita.git
   cd lensakita
   ```
2. Instal dependensi PHP:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`, sesuaikan koneksi database, lalu generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
5. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```
