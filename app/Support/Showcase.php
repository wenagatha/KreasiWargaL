<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Galeri karya dan pengumuman. Aman dipanggil sebelum migrasi tambahan dijalankan:
 * ready() bernilai false sehingga halaman lain tetap berfungsi.
 */
class Showcase
{
    public const CATEGORIES = [
        'umum' => 'Umum',
        'jadwal' => 'Jadwal',
        'hasil' => 'Hasil lomba',
    ];

    private static ?bool $ready = null;

    public static function ready(): bool
    {
        return self::$ready ??= Schema::hasTable('pengumuman') && Schema::hasColumn('karya', 'tampil_galeri');
    }

    /**
     * Karya yang boleh tampil publik: dipilih panitia, terverifikasi, dan berupa gambar.
     */
    public static function galleryQuery(): Builder
    {
        return DB::table('karya as k')
            ->join('pendaftaran as p', 'p.id', '=', 'k.pendaftaran_id')
            ->join('lomba as l', 'l.id', '=', 'p.lomba_id')
            ->where('k.tampil_galeri', 1)
            ->where('p.status', 'Diverifikasi')
            ->where(function ($where): void {
                $where->where('k.file_pdf', 'like', '%.jpg')->orWhere('k.file_pdf', 'like', '%.jpeg')->orWhere('k.file_pdf', 'like', '%.png');
            })
            ->select('k.id', 'k.judul', 'k.peringkat', 'k.file_pdf', 'k.dikirim_pada', 'p.nama_peserta', 'p.asal', 'p.tipe_tim', 'l.kode', 'l.nama as lomba')
            ->orderByRaw("CASE WHEN k.peringkat IS NULL OR k.peringkat = '' THEN 1 ELSE 0 END")
            ->orderByDesc('k.id');
    }

    public static function presentWork(object $row): object
    {
        $row->competition = CompetitionCatalog::meta($row->kode)['short_name'] ?? $row->lomba;
        $row->has_rank = filled($row->peringkat);

        return $row;
    }

    public static function announcementsQuery(?string $category = null): Builder
    {
        return DB::table('pengumuman as a')
            ->leftJoin('lomba as l', 'l.id', '=', 'a.lomba_id')
            ->where('a.dipublikasi', 1)
            ->when($category && isset(self::CATEGORIES[$category]), fn (Builder $query) => $query->where('a.kategori', $category))
            ->select('a.*', 'l.nama as lomba')
            ->orderByDesc('a.disematkan')
            ->orderByDesc('a.dibuat_pada')
            ->orderByDesc('a.id');
    }
}
