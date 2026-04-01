@extends('layouts.app')
@section('title', 'Koleksi Saya - Pustakaan')

@section('content')
<div class="card card-custom p-4">
    <h3 class="fw-bold mb-4" style="color: var(--pink-primary);">Koleksi Buku Saya</h3>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-custom text-center">
                <tr>
                    <th width="50">No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($koleksis as $index => $kol)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold text-dark">{{ $kol->buku->judul }}</td>
                    <td>{{ $kol->buku->penulis }}</td>
                    <td class="text-center">
                        <a href="{{ route('katalog.show', $kol->buku_id) }}" class="btn btn-info text-white btn-sm shadow-sm">Lihat</a>
                        <form action="{{ route('koleksi.destroy', $kol->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dari koleksi?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm shadow-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Koleksi masih kosong.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection