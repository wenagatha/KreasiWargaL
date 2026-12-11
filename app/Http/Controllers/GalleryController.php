<?php

namespace App\Http\Controllers;

use App\Support\CompetitionCatalog;
use App\Support\Showcase;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $ready = Showcase::ready();
        $competitions = CompetitionCatalog::all();
        $selected = $competitions->firstWhere('code', (string) $request->query('lomba'));

        $works = null;
        if ($ready) {
            $query = Showcase::galleryQuery();
            if ($selected) {
                $query->where('l.kode', $selected->code);
            }
            $works = $query->paginate(12)->withQueryString();
            $works->getCollection()->transform(fn (object $row): object => Showcase::presentWork($row));
        }

        return view('public.gallery.index', [
            'ready' => $ready,
            'works' => $works,
            'competitions' => $competitions,
            'selected' => $selected,
        ]);
    }

    public function show(int $work): View
    {
        abort_unless(Showcase::ready(), 404);
        $item = Showcase::galleryQuery()->where('k.id', $work)->first();
        abort_unless($item, 404);

        return view('public.gallery.show', [
            'work' => Showcase::presentWork($item),
            'competition' => CompetitionCatalog::find($item->kode),
        ]);
    }

    /**
     * Gambar karya hanya dilayani untuk karya yang dipilih panitia untuk galeri.
     */
    public function image(int $work): BinaryFileResponse
    {
        abort_unless(Showcase::ready(), 404);
        $item = Showcase::galleryQuery()->where('k.id', $work)->first();
        abort_unless($item, 404);
        $path = $this->uploadPath($item->file_pdf);
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
