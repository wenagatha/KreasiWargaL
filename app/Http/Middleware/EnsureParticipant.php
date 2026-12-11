<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureParticipant
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->session()->get('uid');
        $isParticipant = $id && DB::table('pengguna')->where('id', $id)->where('role', 'peserta')->exists();

        if (! $isParticipant) {
            if ($request->isMethod('GET')) {
                return redirect()->route('login', ['next' => $request->getRequestUri()]);
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
