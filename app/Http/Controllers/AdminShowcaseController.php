<?php

namespace App\Http\Controllers;

use App\Support\Showcase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminShowcaseController extends Controller
{
    public function announcements(?int $announcement = null): View
    {
        $ready = Showcase::ready();
        $items = $ready
            ? DB::table('pengumuman as a')->leftJoin('lomba as l', 'l.id', '=', 'a.lomba_id')
                ->select('a.*', 'l.nama as lomba')->orderByDesc('a.disematkan')->orderByDesc('a.dibuat_pada')->orderByDesc('a.id')->get()
                ->map(function (object $row): object {
                    $row->tanggal = Carbon::parse($row->dibuat_pada);

                    return $row;
                })
            : collect();
        $editing = $ready && $announcement ? DB::table('pengumuman')->where('id', $announcement)->first() : null;
        abort_if($announcement && ! $editing && $ready, 404);

        return view('admin.announcements', [
            'ready' => $ready,
            'items' => $items,
            'editing' => $editing,
            'categories' => Showcase::CATEGORIES,
            'competitions' => DB::table('lomba')->orderBy('id')->get(),
            'adminName' => session('admin'),
        ]);
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        abort_unless(Showcase::ready(), 503, 'Jalankan migrasi galeri dan pengumuman terlebih dahulu.');
        $data = $this->validated($request);

        DB::table('pengumuman')->insert($data + ['penulis' => (string) session('admin'), 'dibuat_pada' => now()]);

        if ($data['dipublikasi']) {
            $this->notifyParticipants($data['judul'], $data['lomba_id']);
        }

        return redirect()->route('admin.announcements')->with('success', 'Pengumuman dipublikasikan.');
    }

    public function updateAnnouncement(Request $request, int $announcement): RedirectResponse
    {
        abort_unless(Showcase::ready(), 503);
        abort_unless(DB::table('pengumuman')->where('id', $announcement)->exists(), 404);
        DB::table('pengumuman')->where('id', $announcement)->update($this->validated($request));

        return redirect()->route('admin.announcements')->with('success', 'Pengumuman diperbarui.');
    }

    public function deleteAnnouncement(int $announcement): RedirectResponse
    {
        abort_unless(Showcase::ready(), 503);
        DB::table('pengumuman')->where('id', $announcement)->delete();

        return redirect()->route('admin.announcements')->with('success', 'Pengumuman dihapus.');
    }

    public function gallery(): View
    {
        $ready = Showcase::ready();
        $works = $ready
            ? DB::table('karya as k')
                ->join('pendaftaran as p', 'p.id', '=', 'k.pendaftaran_id')
                ->join('lomba as l', 'l.id', '=', 'p.lomba_id')
                ->where('p.status', 'Diverifikasi')
                ->where(function ($where): void {
                    $where->where('k.file_pdf', 'like', '%.jpg')->orWhere('k.file_pdf', 'like', '%.jpeg')->orWhere('k.file_pdf', 'like', '%.png');
                })
                ->select('k.id', 'k.judul', 'k.tampil_galeri', 'k.peringkat', 'p.id as pendaftaran_id', 'p.nama_peserta', 'p.asal', 'l.nama as lomba')
                ->orderByDesc('k.tampil_galeri')->orderByDesc('k.id')->get()
            : collect();

        return view('admin.gallery', ['ready' => $ready, 'works' => $works, 'adminName' => session('admin')]);
    }

    public function updateGallery(Request $request, int $work): RedirectResponse
    {
        abort_unless(Showcase::ready(), 503);
        $entry = DB::table('karya as k')->join('pendaftaran as p', 'p.id', '=', 'k.pendaftaran_id')
            ->where('k.id', $work)->select('k.id', 'k.file_pdf', 'p.status', 'p.pengguna_id', 'p.lomba_id')->first();
        abort_unless($entry, 404);

        $data = $request->validate(['peringkat' => ['nullable', 'string', 'max:40']]);
        $show = $request->boolean('tampil');

        if ($show && ($entry->status !== 'Diverifikasi' || ! preg_match('/\.(jpe?g|png)$/i', (string) $entry->file_pdf))) {
            return back()->with('error', 'Hanya poster gambar yang sudah terverifikasi yang bisa masuk galeri.');
        }

        DB::table('karya')->where('id', $work)->update([
            'tampil_galeri' => $show,
            'peringkat' => trim((string) ($data['peringkat'] ?? '')) ?: null,
        ]);

        return back()->with('success', $show ? 'Karya ditampilkan di galeri.' : 'Pengaturan galeri disimpan.');
    }

    /**
     * @return array{judul: string, isi: string, kategori: string, lomba_id: int|null, disematkan: bool, dipublikasi: bool}
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:3000'],
            'kategori' => ['required', Rule::in(array_keys(Showcase::CATEGORIES))],
            'lomba_id' => ['nullable', 'integer', Rule::exists('lomba', 'id')],
        ]);

        return [
            'judul' => trim($data['judul']),
            'isi' => trim($data['isi']),
            'kategori' => $data['kategori'],
            'lomba_id' => $data['lomba_id'] ?? null,
            'disematkan' => $request->boolean('disematkan'),
            'dipublikasi' => $request->boolean('dipublikasi'),
        ];
    }

    /**
     * Kabari peserta: pendaftar lomba terkait, atau semua peserta jika pengumuman umum.
     */
    private function notifyParticipants(string $title, ?int $competitionId): void
    {
        $ids = $competitionId
            ? DB::table('pendaftaran')->where('lomba_id', $competitionId)->distinct()->pluck('pengguna_id')
            : DB::table('pengguna')->where('role', 'peserta')->pluck('id');

        $message = mb_substr('Pengumuman baru: '.$title, 0, 255);
        foreach ($ids->chunk(500) as $chunk) {
            DB::table('notifikasi')->insert($chunk->map(fn ($id): array => [
                'pengguna_id' => $id, 'lomba_id' => $competitionId, 'pesan' => $message, 'dibuat_pada' => now(),
            ])->all());
        }
    }
}
