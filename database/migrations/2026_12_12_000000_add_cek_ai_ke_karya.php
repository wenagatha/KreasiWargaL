<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | Migrasi hanya-menambah (aman untuk database lama), pola sama dengan migrasi galeri.
 | Jalankan hanya berkas ini:
 |   php artisan migrate --path=database/migrations/2026_12_12_000000_add_cek_ai_ke_karya.php
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('karya')) {
            return;
        }

        Schema::table('karya', function (Blueprint $table) {
            if (! Schema::hasColumn('karya', 'ai_skor')) {
                $table->float('ai_skor')->nullable();
            }
            if (! Schema::hasColumn('karya', 'ai_jejak')) {
                $table->string('ai_jejak', 255)->default(''); // kata kunci metadata, dipisah koma
            }
            // menunggu | selesai | dilewati (mis. PDF) | gagal
            if (! Schema::hasColumn('karya', 'ai_status')) {
                $table->string('ai_status', 20)->default('menunggu');
            }
            if (! Schema::hasColumn('karya', 'perlu_cek_ai')) {
                $table->boolean('perlu_cek_ai')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->dropColumn(['ai_skor', 'ai_jejak', 'ai_status', 'perlu_cek_ai']);
        });
    }
};
