<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | Migrasi hanya-menambah (aman untuk database lama):
 |  - karya.tampil_galeri / karya.peringkat  → karya terverifikasi yang dipilih panitia untuk galeri
 |  - tabel pengumuman                        → pengumuman panitia (umum, jadwal, hasil lomba)
 | Jalankan hanya berkas ini pada database lama:
 |  php artisan migrate --path=database/migrations/2026_12_11_000000_add_galeri_dan_pengumuman.php
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('karya')) {
            Schema::table('karya', function (Blueprint $table) {
                if (! Schema::hasColumn('karya', 'tampil_galeri')) {
                    $table->boolean('tampil_galeri')->default(false);
                }
                if (! Schema::hasColumn('karya', 'peringkat')) {
                    $table->string('peringkat', 40)->nullable();
                }
            });
        }

        if (! Schema::hasTable('pengumuman')) {
            Schema::create('pengumuman', function (Blueprint $table) {
                $table->increments('id');
                $table->string('judul', 200);
                $table->text('isi');
                $table->string('kategori', 20)->default('umum');
                $table->unsignedTinyInteger('lomba_id')->nullable();
                $table->boolean('disematkan')->default(false);
                $table->boolean('dipublikasi')->default(true);
                $table->string('penulis', 120)->default('');
                $table->dateTime('dibuat_pada')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
        if (Schema::hasTable('karya')) {
            Schema::table('karya', function (Blueprint $table) {
                foreach (['tampil_galeri', 'peringkat'] as $column) {
                    if (Schema::hasColumn('karya', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
