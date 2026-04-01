@extends('layouts.app')
@section('title', 'Katalog Buku - Pustakaan')

@section('content')
<div class="mb-4 text-center">
    <h2 class="fw-bold" style="color: var(--pink-primary);">Katalog Buku</h2>
    <p class="text-muted">Silakan pilih buku yang ingin Anda baca atau pinjam.</p>
</div>

<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse($bukus as $buku)
        <div class="col">
            <div class="card h-100 card-custom shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="display-3 mb-3">📚</div>
                    <h5 class="card-title fw-bold text-dark">{{ $buku->judul }}</h5>
                    <p class="card-text text-muted small mb-2">{{ $buku->penulis }}</p>
                    <span class="badge bg-light text-dark border mb-3">{{ $buku->kategori->nama_kategori ?? '-' }}</span>
                    <div class="d-grid mt-2">
                        <a href="{{ route('katalog.show', $buku->id) }}" class="btn btn-pink shadow-sm">Lihat Detail</a>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 text-center pb-3">
                    <small class="text-muted">Stok: <b class="{{ $buku->stok > 0 ? 'text-success' : 'text-danger' }}">{{ $buku->stok }}</b></small>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-secondary text-center p-4 shadow-sm border-0">
                Belum ada buku di perpustakaan.
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-5">
    {{ $bukus->links('pagination::bootstrap-5') }}
</div>
@endsection