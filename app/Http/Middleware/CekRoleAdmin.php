<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRoleAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika bukan admin, tendang ke dashboard dengan pesan error
        if (!Auth::check() || Auth::user()->role != 'admin') {
            return redirect('/dashboard')->with('success', 'Akses ditolak. Halaman ini khusus Admin.');
        }
        return $next($request);
    }
}