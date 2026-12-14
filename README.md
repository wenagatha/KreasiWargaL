# KreasiWarga

Platform lomba poster digital untuk lingkup RT/RW. Dibangun dengan Laravel 13, PHP 8.3, dan Blade.

## Menjalankan lokal dengan SQLite

1. Pastikan PHP 8.3+, Composer, dan ekstensi `pdo_sqlite` tersedia.
2. Salin `.env.example` menjadi `.env`, lalu set `APP_ENV=local` dan `DB_CONNECTION=sqlite`.
3. Buat database SQLite:

       php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"

4. Instal dependensi dan buat key aplikasi:

       composer install
       php artisan key:generate

5. Jalankan migrasi dan seeder contoh lokal:

       php artisan migrate
       php artisan db:seed

6. Jalankan aplikasi:

       php artisan serve

Seeder lokal membuat satu panitia (`panitia@example.com`) dan dua peserta contoh dengan password
`password123`. Seeder hanya berjalan saat `APP_ENV=local`.

Untuk membuat panitia lain, jalankan:

    php artisan panitia:buat email@example.com "Nama Panitia"

Perintah akan meminta password melalui prompt.

## Rute utama

Publik:

- `/` landing
- `/galeri`, `/galeri/{karya}`
- `/pemenang`
- `/pengumuman`
- `/masuk`, `/daftar-akun`
- `/karya/{karya}/poster`

Peserta:

- `/beranda`
- `/karya/unggah`
- `/notifikasi`, `/notifikasi/baca`
- `/riwayat`
- `/profil`, `/profil/kata-sandi`

Panitia:

- `/panitia/dashboard`
- `/panitia/karya`, `/panitia/karya/{karya}`
- `/panitia/ai-detector`
- `/panitia/kandidat`
- `/panitia/pemenang`
- `/panitia/pengumuman`
- `/panitia/notifikasi`, `/panitia/riwayat`, `/panitia/profil`

## Penyimpanan berkas

Semua poster dan foto profil dilayani melalui `App\Support\BerkasStorage`. Implementasi saat ini
tetap memakai disk lokal dan nilai `KREASIWARGA_UPLOAD_PATH` dari konfigurasi.
