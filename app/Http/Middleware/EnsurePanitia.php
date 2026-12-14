<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePanitia
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()?->isPanitia()) {
            return $next($request);
        }

        if (Auth::check() && Auth::user()?->isPeserta()) {
            return redirect()->route('beranda');
        }

        if ($request->isMethod('GET')) {
            return redirect()->route('login', ['next' => $request->getRequestUri()]);
        }

        return redirect()->route('login');
    }
}
