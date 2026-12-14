<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePeserta
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()?->isPeserta()) {
            return $next($request);
        }

        if (Auth::check() && Auth::user()?->isPanitia()) {
            return redirect()->route('panitia.dashboard');
        }

        if ($request->isMethod('GET')) {
            return redirect()->route('login', ['next' => $request->getRequestUri()]);
        }

        return redirect()->route('login');
    }
}
