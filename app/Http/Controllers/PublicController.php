<?php

namespace App\Http\Controllers;

use App\Support\CompetitionCatalog;
use App\Support\Showcase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function landing(): View
    {
        $competitions = CompetitionCatalog::all();
        $ready = Showcase::ready();
        $works = $ready ? Showcase::galleryQuery()->limit(3)->get()->map(fn (object $row): object => Showcase::presentWork($row)) : collect();
        $announcements = $ready
            ? Showcase::announcementsQuery()->limit(3)->get()->map(function (object $row): object {
                $row->tanggal = Carbon::parse($row->dibuat_pada);

                return $row;
            })
            : collect();

        return view('public.landing', [
            'works' => $works,
            'announcements' => $announcements,
            'featured' => $competitions->take(3),
            'stats' => [
                'competitions' => $competitions->count(),
                'registrations' => DB::table('pendaftaran')->count(),
                'works' => DB::table('karya')->count(),
            ],
        ]);
    }

    public function competitions(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        return view('public.competitions.index', [
            'competitions' => CompetitionCatalog::all($search),
            'search' => $search,
        ]);
    }

    public function competition(string $category): View
    {
        $competition = CompetitionCatalog::find($category);
        abort_unless($competition, 404);

        $registration = null;
        if ($user = $this->participant()) {
            $registration = DB::table('pendaftaran as p')
                ->leftJoin('karya as k', 'k.pendaftaran_id', '=', 'p.id')
                ->where('p.pengguna_id', $user->id)
                ->where('p.lomba_id', $competition->id)
                ->select('p.id', 'p.status', 'k.id as karya_id')
                ->first();
        }

        return view('public.competitions.show', compact('competition', 'registration'));
    }
}
