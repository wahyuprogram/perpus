<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRoleAdminPetugas
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login atau rolenya pengguna, tendang ke katalog
        if (!Auth::check() || Auth::user()->role == 'pengguna') {
            return redirect('/katalog');
        }
        return $next($request);
    }
}