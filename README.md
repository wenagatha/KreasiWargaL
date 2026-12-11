# KreasiWarga

Platform kreativitas warga untuk menyelenggarakan lomba, mengumpulkan karya digital, melakukan
verifikasi, dan menampilkan hasil karya di lingkungan RT/RW. Dibangun dengan Laravel 13 dan Blade.

## Menjalankan di XAMPP

1. Pastikan PHP 8.3+, Composer, ekstensi `pdo_mysql` dan `zip` tersedia.
2. Jalankan Apache dan MySQL. Database lama `db_kemenham` dan tabel-tabelnya harus sudah ada
   (nama database sengaja tidak diganti agar data lama tetap terbaca).
3. Salin `.env.example` menjadi `.env`, sesuaikan `APP_URL` dan `DB_*`.
4. Jalankan `composer install` dan `php artisan key:generate`.
5. Buka `APP_URL`. Alternatif: `php artisan serve`.

Jangan jalankan `php artisan migrate` pada database lama. Referensi skema: `php/migrations/00_schema.sql`.

## Katalog kompetisi

Metadata kompetisi (nama, deskripsi, sampul, ketentuan, kebijakan AI) ada di
`config/kreasiwarga.php`, kuncinya sama dengan kolom `lomba.kode`. Tenggat dibaca dari
`lomba.batas_daftar`. Untuk menambah baris `lomba` contoh tanpa menghapus data:

    php artisan db:seed --class=KreasiWargaLombaSeeder

## Galeri karya dan pengumuman

Fitur ini butuh dua kolom baru di `karya` (`tampil_galeri`, `peringkat`) dan tabel `pengumuman`.
Migrasinya hanya menambah, tidak mengubah data lama. Jalankan **salah satu**:

    php artisan migrate --path=database/migrations/2026_12_11_000000_add_galeri_dan_pengumuman.php

atau impor `php/migrations/01_galeri_pengumuman.sql` lewat phpMyAdmin (MariaDB/XAMPP).
Sebelum migrasi dijalankan, aplikasi tetap berfungsi dan halaman terkait menampilkan keterangan "belum aktif".

- Panitia memilih karya galeri di `/admin/galeri` (hanya poster gambar yang sudah terverifikasi).
- Panitia menulis pengumuman di `/admin/pengumuman`; pengumuman baru juga dikirim sebagai notifikasi.

## Rute utama

- Publik: `/`, `/kompetisi`, `/kompetisi/{kode}`, `/galeri`, `/galeri/{id}`, `/pengumuman`, `/masuk`, `/daftar-akun`
- Peserta: `/dashboard`, `/kompetisi-saya`, `/kirim-karya`, `/karya`, `/akun/notifikasi`, `/profil`,
  `/lomba/{kode}/daftar`, `/lomba/{kode}/unggah`
- Panitia: `/admin/masuk`, `/admin/dashboard`, `/admin/galeri`, `/admin/pengumuman`

Berkas unggahan disimpan di luar direktori publik dan diakses lewat rute yang memeriksa izin.
Aset desain ada di `public/css/kreasiwarga.css` dan `public/images/kreasiwarga/`.
