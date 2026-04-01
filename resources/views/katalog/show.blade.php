@extends('layouts.app')
@section('title', 'Detail Buku - Pustakaan')
@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card card-custom p-4">
            <h2 class="fw-bold" style="color: var(--pink-primary);">{{ $buku->judul }}</h2>
            <table class="table table-borderless mt-3">
                <tr><th width="150">Kategori</th><td>: <span class="badge bg-secondary">{{ $buku->kategori->nama_kategori ?? '-' }}</span></td></tr>
                <tr><th>Penulis</th><td>: {{ $buku->penulis }}</td></tr>
                <tr><th>Penerbit</th><td>: {{ $buku->penerbit }}</td></tr>
                <tr><th>Tahun Terbit</th><td>: {{ $buku->tahun_terbit }}</td></tr>
                <tr><th>Stok</th><td>: <span class="badge {{ $buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">{{ $buku->stok }}</span></td></tr>
            </table>
            <h5 class="mt-3 fw-bold">Deskripsi:</h5>
            <div class="p-3 bg-light rounded border">{{ $buku->deskripsi ?? 'Tidak ada deskripsi.' }}</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center">
            <h4 class="fw-bold mb-4">Aksi</h4>
            @if(Auth::user()->role == 'pengguna')
                @if($buku->stok > 0)
                    <form action="{{ route('peminjaman.store') }}" method="POST" class="mb-2">
                        @csrf <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                        <button type="submit" class="btn btn-pink w-100 py-2 fw-bold">Pinjam Buku Ini</button>
                    </form>
                @else
                    <div class="alert alert-danger p-2 mb-2">Stok Habis</div>
                @endif
                <form action="{{ route('koleksi.store') }}" method="POST">
                    @csrf <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                    <button type="submit" class="btn btn-outline-secondary w-100 py-2">+ Tambah Koleksi</button>
                </form>
            @else
                <div class="alert alert-warning p-2">Khusus pengguna.</div>
            @endif
        </div>
    </div>
</div>

<div class="card card-custom p-4 mt-4">
    <h4 class="fw-bold mb-4">Ulasan Pembaca</h4>
    
    @if(Auth::user()->role == 'pengguna')
    <div class="p-4 bg-light rounded border mb-4">
        <h5 class="mb-3">Beri Ulasan</h5>
        <form action="{{ route('ulasan.store') }}" method="POST">
            @csrf <input type="hidden" name="buku_id" value="{{ $buku->id }}">
            <div class="mb-3">
                <label class="form-label fw-bold">Rating (1-5)</label>
                <input type="number" name="rating" min="1" max="5" class="form-control w-25 shadow-sm" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Ulasan</label>
                <textarea name="ulasan" class="form-control shadow-sm" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-pink">Kirim Ulasan</button>
        </form>
    </div>
    @endif

    @forelse($ulasans as $u)
        <div class="border-bottom pb-3 mb-3">
            <div class="fw-bold">{{ $u->user->name }} <span class="text-warning">★ {{ $u->rating }}/5</span></div>
            <div class="text-muted mt-1">"{{ $u->ulasan }}"</div>
        </div>
    @empty
        <p class="text-muted">Belum ada ulasan.</p>
    @endforelse
</div>
@endsection