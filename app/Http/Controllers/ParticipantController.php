<?php

namespace App\Http\Controllers;

use App\Support\CompetitionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ParticipantController extends Controller
{
    private const FINISHED_STATUSES = ['Diverifikasi', 'Ditolak'];

    public function dashboard(): View
    {
        $user = $this->participant();
        $registrations = CompetitionCatalog::registrationsFor((int) $user->id);
        $revisions = $registrations->where('status', 'Perlu revisi')->values();
        $withoutWork = $registrations->where('has_work', false)->where('status', 'Terdaftar')->values();

        $deadline = $registrations
            ->filter(fn (object $row): bool => $row->competition->deadline && $row->competition->open
                && in_array($row->status, ['Terdaftar', 'Perlu revisi'], true))
            ->sortBy(fn (object $row) => $row->competition->deadline)
            ->first();

        $remaining = null;
        if ($deadline) {
            $diff = now()->diff($deadline->competition->deadline);
            $remaining = ['days' => $diff->days, 'hours' => $diff->h, 'minutes' => $diff->i];
        }

        return view('participant.dashboard', [
            'user' => $user,
            'registrations' => $registrations,
            'revisions' => $revisions,
            'withoutWork' => $withoutWork,
            'deadline' => $deadline,
            'remaining' => $remaining,
            'stats' => [
                'joined' => $registrations->count(),
                'active' => $registrations->reject(fn (object $row): bool => in_array($row->status, self::FINISHED_STATUSES, true))->count(),
                'submitted' => $registrations->where('has_work', true)->count(),
                'verified' => $registrations->where('status', 'Diverifikasi')->count(),
                'revisions' => $revisions->count(),
            ],
            'notifications' => DB::table('notifikasi')->where('pengguna_id', $user->id)->orderByDesc('id')->limit(4)->get(),
        ]);
    }

    public function competitions(Request $request): View
    {
        $user = $this->participant();
        $registrations = CompetitionCatalog::registrationsFor((int) $user->id);
        $filter = in_array($request->query('filter'), ['aktif', 'selesai'], true) ? $request->query('filter') : 'semua';

        $visible = match ($filter) {
            'aktif' => $registrations->reject(fn (object $row): bool => in_array($row->status, self::FINISHED_STATUSES, true)),
            'selesai' => $registrations->filter(fn (object $row): bool => in_array($row->status, self::FINISHED_STATUSES, true)),
            default => $registrations,
        };

        $joinedIds = $registrations->pluck('lomba_id')->all();
        $available = CompetitionCatalog::all()
            ->filter(fn (object $competition): bool => $competition->open && ! in_array($competition->id, $joinedIds, true))
            ->values();

        return view('participant.competitions', [
            'registrations' => $visible->values(),
            'counts' => [
                'semua' => $registrations->count(),
                'aktif' => $registrations->reject(fn (object $row): bool => in_array($row->status, self::FINISHED_STATUSES, true))->count(),
                'selesai' => $registrations->filter(fn (object $row): bool => in_array($row->status, self::FINISHED_STATUSES, true))->count(),
            ],
            'filter' => $filter,
            'available' => $available,
        ]);
    }

    public function chooseCompetition(): View
    {
        $user = $this->participant();
        $registrations = CompetitionCatalog::registrationsFor((int) $user->id)->keyBy('lomba_id');

        return view('participant.submit', [
            'competitions' => CompetitionCatalog::all(),
            'registrations' => $registrations,
        ]);
    }

    public function submissions(Request $request): View
    {
        $user = $this->participant();
        $works = CompetitionCatalog::registrationsFor((int) $user->id)->where('has_work', true)->values();
        $filter = in_array($request->query('filter'), ['revisi', 'ditinjau', 'diverifikasi'], true) ? $request->query('filter') : 'semua';

        $visible = match ($filter) {
            'revisi' => $works->where('status', 'Perlu revisi'),
            'ditinjau' => $works->where('status', 'Karya terkirim'),
            'diverifikasi' => $works->where('status', 'Diverifikasi'),
            default => $works,
        };

        return view('participant.submissions', [
            'works' => $visible->values(),
            'counts' => [
                'semua' => $works->count(),
                'revisi' => $works->where('status', 'Perlu revisi')->count(),
                'ditinjau' => $works->where('status', 'Karya terkirim')->count(),
                'diverifikasi' => $works->where('status', 'Diverifikasi')->count(),
            ],
            'filter' => $filter,
            'revisionNotes' => $works->where('status', 'Perlu revisi')->filter(fn (object $row): bool => filled($row->catatan_admin))->values(),
        ]);
    }

    public function notifications(): View
    {
        $user = $this->participant();

        return view('participant.notifications', [
            'notifications' => DB::table('notifikasi')->where('pengguna_id', $user->id)->orderByDesc('id')->limit(100)->get()
                ->map(function (object $row): object {
                    $row->waktu = Carbon::parse($row->dibuat_pada);

                    return $row;
                }),
        ]);
    }

    public function markNotificationsRead(): RedirectResponse
    {
        $user = $this->participant();
        DB::table('notifikasi')->where('pengguna_id', $user->id)->where('dibaca', 0)->update(['dibaca' => 1]);

        return redirect()->route('account.notifications')->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
