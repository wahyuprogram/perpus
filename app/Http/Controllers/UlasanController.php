<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'rating'  => 'required|integer|min:1|max:5',
            'ulasan'  => 'required|string'
        ]);

        Ulasan::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'rating'  => $request->rating,
            'ulasan'  => $request->ulasan
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan!');
    }
}