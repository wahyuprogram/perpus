<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class KatalogController extends Controller
{
    public function index()
    {
        // Menampilkan buku per 10 item (prev/next otomatis dari Laravel)
        $bukus = Buku::with('kategori')->paginate(10);
        return view('katalog.index', compact('bukus'));
    }

    public function show(Buku $buku)
    {
        // Mengambil detail buku beserta ulasannya (jika ada)
        $ulasans = $buku->ulasans()->with('user')->get();
        return view('katalog.show', compact('buku', 'ulasans'));
    }
}