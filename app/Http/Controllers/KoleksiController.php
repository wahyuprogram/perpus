<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KoleksiController extends Controller
{
    public function index()
    {
        $koleksis = Koleksi::with('buku')->where('user_id', Auth::id())->get();
        return view('koleksi.index', compact('koleksis'));
    }

    public function store(Request $request)
    {
        // Menyimpan ke koleksi, memastikan tidak ada data ganda untuk buku yang sama
        Koleksi::firstOrCreate([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id
        ]);
        
        return back()->with('success', 'Buku berhasil ditambahkan ke Koleksi Saya!');
    }

    public function destroy($id)
    {
        Koleksi::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Buku dihapus dari koleksi.');
    }
}