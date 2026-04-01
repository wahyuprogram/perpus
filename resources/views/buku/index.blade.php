@extends('layouts.app')
@section('title', 'Data Buku - Pustakaan')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0" style="color: var(--pink-primary);">Daftar Buku</h3>
        <a href="{{ route('buku.create') }}" class="btn btn-pink shadow-sm">+ Tambah Buku</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-custom text-center">
                <tr>
                    <th width="50">No</th>
                    <th>Judul Buku</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $index => $buku)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $buku->judul }}</td>
                    <td><span class="badge bg-secondary">{{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span></td>
                    <td>{{ $buku->penulis }}</td>
                    <td class="text-center">{{ $buku->tahun_terbit }}</td>
                    <td class="text-center"><span class="badge {{ $buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">{{ $buku->stok }}</span></td>
                    <td class="text-center">
                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning btn-sm shadow-sm">Edit</a>
                        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm shadow-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-3">Belum ada data buku.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection