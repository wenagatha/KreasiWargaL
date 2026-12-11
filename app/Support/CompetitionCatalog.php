<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Menggabungkan metadata kompetisi di config/kreasiwarga.php dengan baris tabel `lomba`.
 * Hanya kompetisi yang ada di keduanya yang tampil di halaman publik.
 */
class CompetitionCatalog
{
    public const FALLBACK_COVER = 'images/kreasiwarga/poster-1.jpg';

    /**
     * @return array<string, mixed>|null
     */
    public static function meta(string $code): ?array
    {
        $meta = config('kreasiwarga.competitions.'.$code);

        return is_array($meta) ? $meta : null;
    }

    /**
     * @return Collection<int, object>
     */
    public static function all(string $search = ''): Collection
    {
        $codes = array_keys(config('kreasiwarga.competitions', []));
        $rows = DB::table('lomba as l')
            ->leftJoin('pendaftaran as p', 'p.lomba_id', '=', 'l.id')
            ->whereIn('l.kode', $codes)
            ->groupBy('l.id', 'l.kode', 'l.nama', 'l.batas_daftar')
            ->select('l.id', 'l.kode', 'l.nama', 'l.batas_daftar')
            ->selectRaw('COUNT(p.id) as peserta')
            ->orderBy('l.id')
            ->get();

        return $rows->map(fn (object $row): object => self::present($row))
            ->filter(function (object $competition) use ($search): bool {
                return $search === ''
                    || mb_stripos($competition->name.' '.$competition->category.' '.$competition->tagline, $search) !== false;
            })
            ->values();
    }

    public static function find(string $code): ?object
    {
        if (! self::meta($code)) {
            return null;
        }

        $row = DB::table('lomba as l')
            ->leftJoin('pendaftaran as p', 'p.lomba_id', '=', 'l.id')
            ->where('l.kode', $code)
            ->groupBy('l.id', 'l.kode', 'l.nama', 'l.batas_daftar')
            ->select('l.id', 'l.kode', 'l.nama', 'l.batas_daftar')
            ->selectRaw('COUNT(p.id) as peserta')
            ->first();

        return $row ? self::present($row) : null;
    }

    /**
     * Data tampilan untuk satu baris `lomba`. Kompetisi lama tanpa entri config
     * tetap bisa ditampilkan dengan data minimal (mis. pendaftaran lama).
     */
    public static function present(object $row): object
    {
        $meta = self::meta($row->kode) ?? [];
        $deadline = ! empty($row->batas_daftar) ? Carbon::parse($row->batas_daftar) : null;
        if ($deadline && $deadline->format('H:i:s') === '00:00:00') {
            $deadline = $deadline->endOfDay();
        }
        $open = $deadline === null || now()->lessThanOrEqualTo($deadline);
        $policy = $meta['ai_policy'] ?? null;

        return (object) [
            'id' => (int) $row->id,
            'code' => $row->kode,
            'name' => $meta['name'] ?? $row->nama,
            'short_name' => $meta['short_name'] ?? $row->nama,
            'category' => $meta['category'] ?? 'Kompetisi',
            'scope' => $meta['scope'] ?? 'Semua warga',
            'cover' => $meta['cover'] ?? self::FALLBACK_COVER,
            'tagline' => $meta['tagline'] ?? '',
            'description' => $meta['description'] ?? '',
            'rules' => $meta['rules'] ?? [],
            'ai_policy' => $policy,
            'ai_policy_label' => $policy ? (config('kreasiwarga.ai_policies')[$policy] ?? null) : null,
            'deadline' => $deadline,
            'open' => $open,
            'participants' => (int) ($row->peserta ?? 0),
            'configured' => (bool) $meta,
        ];
    }

    /**
     * Pendaftaran milik satu peserta beserta karya dan data tampilan kompetisinya.
     *
     * @return Collection<int, object>
     */
    public static function registrationsFor(int $userId): Collection
    {
        return DB::table('pendaftaran as p')
            ->join('lomba as l', 'l.id', '=', 'p.lomba_id')
            ->leftJoin('karya as k', 'k.pendaftaran_id', '=', 'p.id')
            ->where('p.pengguna_id', $userId)
            ->select(
                'p.*',
                'l.kode',
                'l.nama as lomba',
                'l.batas_daftar',
                'k.id as karya_id',
                'k.judul',
                'k.file_pdf',
                'k.file_word',
                'k.file_pernyataan',
                'k.file_kartu as karya_file_kartu',
                'k.dikirim_pada',
            )
            ->when(Showcase::ready(), fn ($query) => $query->addSelect('k.tampil_galeri', 'k.peringkat'))
            ->orderByDesc('p.dibuat_pada')
            ->get()
            ->map(function (object $row): object {
                $row->competition = self::present((object) [
                    'id' => $row->lomba_id,
                    'kode' => $row->kode,
                    'nama' => $row->lomba,
                    'batas_daftar' => $row->batas_daftar,
                ]);
                $row->has_work = $row->karya_id !== null;
                $row->sent_at = $row->dikirim_pada ? Carbon::parse($row->dikirim_pada) : null;
                $row->registered_at = $row->dibuat_pada ? Carbon::parse($row->dibuat_pada) : null;
                $row->poster_is_image = (bool) preg_match('/\.(jpe?g|png)$/i', (string) $row->file_pdf);
                $row->step = self::stage($row, $row->has_work);

                return $row;
            });
    }

    /**
     * Jumlah tahap yang sudah dicapai pada alur: Daftar → Unggah → Ditinjau → Terverifikasi.
     */
    public static function stage(object $registration, bool $hasWork): int
    {
        return match ((string) $registration->status) {
            'Diverifikasi' => 4,
            'Karya terkirim', 'Ditolak' => 3,
            'Perlu revisi' => 2,
            default => $hasWork ? 3 : 1,
        };
    }
}
