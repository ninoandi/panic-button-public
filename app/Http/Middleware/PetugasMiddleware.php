<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PetugasMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->isPetugas()) {
            abort(403, 'Akses hanya untuk petugas.');
        }

        return $next($request);
    }
}