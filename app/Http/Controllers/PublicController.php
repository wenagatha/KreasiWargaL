<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\Lomba;                                   // BARU
use App\Models\Pengumuman;
use App\Models\User;
use App\Support\BerkasStorage;
use App\Support\LombaStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicController extends Controller
{
    public function landing(): View
    {
        // DIUBAH: kompetisi diambil dari tabel lombas, bukan dari config
        $competitions = Lomba::tampil()
            ->with('rts')
            ->withCount('karya')
            ->take(3)
            ->get()
            ->map(function (Lomba $lomba): array {
                $data = $lomba->toKompetisi();

                return [
                    ...$data,
                    ...LombaStatus::resolve($data),
                    'peserta' => $lomba->karya_count,
                ];
            })
            ->all();

        return view('public.landing', [
            'works' => Karya::where('status', Karya::STATUS_DIVERIFIKASI)->latest()->limit(3)->get(),
            'announcements' => Pengumuman::where('dipublikasi', true)->latest()->limit(3)->get(),
            'lomba' => config('kreasiwarga.lomba'),
            'competitions' => $competitions,
            'stats' => [
                'participants' => User::where('role', User::ROLE_PESERTA)->count(),
                'works' => Karya::count(),
            ],
        ]);
    }

    public function lombaCover(Lomba $lomba, BerkasStorage $storage): BinaryFileResponse
    {
        abort_unless($lomba->gambar, 404);

        return $storage->stream($lomba->gambar);
    }

    public function winners(): View
    {
        return view('public.winners', [
            'winners' => Karya::with('user')
                ->whereNotNull('peringkat')
                ->whereNotNull('diumumkan_pada')
                ->orderBy('peringkat')
                ->get(),
        ]);
    }

    public function poster(Karya $karya, BerkasStorage $storage): BinaryFileResponse
    {
        $user = Auth::user();
        abort_unless(
            $karya->status === Karya::STATUS_DIVERIFIKASI
                || ($user && ($user->id === $karya->user_id || $user->isPanitia())),
            404,
        );

        return $storage->stream($karya->file_poster);
    }

    public function profilePhoto(User $user, BerkasStorage $storage): BinaryFileResponse
    {
        abort_unless($user->foto_profil, 404);

        return $storage->stream($user->foto_profil);
    }
}