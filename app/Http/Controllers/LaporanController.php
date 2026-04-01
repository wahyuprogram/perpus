<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar
        $query = Peminjaman::with(['user', 'buku']);

        // Filter berdasarkan Status (jika dipilih)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan Tanggal Pinjam (jika dipilih)
        if ($request->filled('tgl_awal') && $request->filled('tgl_akhir')) {
            $query->whereBetween('tgl_peminjaman', [$request->tgl_awal, $request->tgl_akhir]);
        }

        // Ambil data per 10 baris (Pagination)
        // appends($request->all()) agar saat klik 'Next', filter tetap menempel
        $peminjamans = $query->latest()->paginate(10)->appends($request->all());

        return view('laporan.index', compact('peminjamans'));
    }
}