<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Cek apakah role user sesuai (misal: 'partner')
        if (Auth::user()->role !== $role) {
            // Jika tidak sesuai, kembalikan error 403 (Forbidden) atau redirect
            abort(403, 'Unauthorized action.');
        }

        // 3. Jika lolos, izinkan request lanjut
        return $next($request);
    }
}