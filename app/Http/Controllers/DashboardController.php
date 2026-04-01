<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Jika pengguna biasa nyasar ke sini, kembalikan ke katalog
        if (Auth::user()->role == 'pengguna') {
            return redirect('/katalog');
        }
        
        return view('dashboard.index');
    }
}