<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KreasiWargaLombaSeeder extends Seeder
{
    /**
     * Menambah/memperbarui baris `lomba` contoh. Tidak menghapus data apa pun.
     */
    public function run(): void
    {
        $rows = [
            'lingkunganku-bersih' => ['Lingkunganku Bersih, Wargaku Sehat', '2026-12-20 23:59:00'],
            'gotong-royong' => ['Semangat Gotong Royong RW 05', '2026-12-28 23:59:00'],
            'pesta-rakyat' => ['Pesta Rakyat & Hari Jadi Kampung', '2027-01-15 23:59:00'],
        ];

        foreach ($rows as $kode => [$nama, $batas]) {
            DB::table('lomba')->updateOrInsert(
                ['kode' => $kode],
                ['nama' => $nama, 'batas_daftar' => $batas, 'butuh_word' => false],
            );
        }
    }
}
