<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // ================= BAGIAN PENGGUNA ================= //
    public function riwayat()
    {
        $peminjamans = Peminjaman::where('user_id', Auth::id())->with('buku')->latest()->get();
        return view('peminjaman.user_index', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $buku = Buku::findOrFail($request->buku_id);

        if($buku->stok <= 0) {
            return back()->with('success', 'Maaf, stok buku sedang habis.');
        }

        // Cek apakah user sedang meminjam buku ini
        $cek = Peminjaman::where('user_id', Auth::id())
                ->where('buku_id', $request->buku_id)
                ->whereIn('status', ['menunggu', 'dipinjam'])
                ->first();
                
        if($cek) {
            return back()->with('success', 'Anda sudah mengajukan atau sedang meminjam buku ini.');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'status'  => 'menunggu'
        ]);

        return redirect()->route('peminjaman.user')->with('success', 'Pengajuan berhasil! Menunggu konfirmasi admin.');
    }

    public function batal($id)
    {
        $peminjaman = Peminjaman::where('id', $id)->where('user_id', Auth::id())->where('status', 'menunggu')->firstOrFail();
        $peminjaman->update(['status' => 'batal']);
        
        return back()->with('success', 'Peminjaman berhasil dibatalkan.');
    }

    // ================= BAGIAN ADMIN / PETUGAS ================= //
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'buku'])->latest()->get();
        return view('peminjaman.admin_index', compact('peminjamans'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if($request->aksi == 'setuju') {
            if($peminjaman->buku->stok <= 0) {
                return back()->with('success', 'Stok buku habis, tidak bisa disetujui.');
            }
            // Durasi 7 hari baru berjalan ketika disetujui
            $peminjaman->update([
                'status' => 'dipinjam',
                'tgl_peminjaman' => Carbon::now(),
                'tgl_pengembalian' => Carbon::now()->addDays(7)
            ]);
            $peminjaman->buku->decrement('stok'); // Kurangi stok
            
        } else {
            $peminjaman->update(['status' => 'tolak']);
        }
        
        return back()->with('success', 'Status peminjaman diperbarui.');
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $tgl_kembali_seharusnya = Carbon::parse($peminjaman->tgl_pengembalian);
        $tgl_sekarang = Carbon::now();
        $denda = 0;

        // Validasi Anti-Minus: Denda hanya dihitung jika tanggal sekarang MELEWATI batas waktu
        if($tgl_sekarang->gt($tgl_kembali_seharusnya)) {
            $selisih_hari = $tgl_kembali_seharusnya->diffInDays($tgl_sekarang);
            $denda = $selisih_hari * 1000; // Contoh: Denda Rp. 1.000 per hari
        }

        $peminjaman->update([
            'status' => 'kembali',
            'tgl_dikembalikan' => $tgl_sekarang,
            'denda' => $denda
        ]);

        $peminjaman->buku->increment('stok'); // Kembalikan stok

        return back()->with('success', 'Buku dikembalikan. Total Denda: Rp. ' . number_format($denda, 0, ',', '.'));
    }
}