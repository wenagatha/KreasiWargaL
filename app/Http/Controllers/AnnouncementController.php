<?php

namespace App\Http\Controllers;

use App\Support\Showcase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $ready = Showcase::ready();
        $category = array_key_exists((string) $request->query('kategori'), Showcase::CATEGORIES) ? $request->query('kategori') : null;

        $announcements = null;
        if ($ready) {
            $announcements = Showcase::announcementsQuery($category)->paginate(10)->withQueryString();
            $announcements->getCollection()->transform(function (object $row): object {
                $row->tanggal = Carbon::parse($row->dibuat_pada);

                return $row;
            });
        }

        return view('public.announcements', [
            'ready' => $ready,
            'announcements' => $announcements,
            'category' => $category,
            'categories' => Showcase::CATEGORIES,
        ]);
    }
}
