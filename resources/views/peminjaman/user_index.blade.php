@extends('layouts.app')
@section('title', 'Riwayat Pinjam - Pustakaan')

@section('content')
<div class="card card-custom p-4">
    <h3 class="fw-bold mb-4" style="color: var(--pink-primary);">Riwayat Peminjaman Buku</h3>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-custom text-center">
                <tr>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tenggat Waktu</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $p)
                <tr>
                    <td class="fw-bold text-dark">{{ $p->buku->judul }}</td>
                    <td class="text-center">{{ $p->tgl_peminjaman ?? '-' }}</td>
                    <td class="text-center">{{ $p->tgl_pengembalian ?? '-' }}</td>
                    <td class="text-center">
                        @php
                            $badge = match($p->status) {
                                'menunggu' => 'bg-warning text-dark',
                                'dipinjam' => 'bg-info text-white',
                                'kembali' => 'bg-success',
                                default => 'bg-danger'
                            };
                        @endphp
                        <span class="badge {{ $badge }} px-3 py-2">{{ strtoupper($p->status) }}</span>
                    </td>
                    <td class="text-end fw-bold text-danger">Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($p->status == 'menunggu')
                            <form action="{{ route('peminjaman.batal', $p->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm shadow-sm">Batalkan</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Belum ada riwayat peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection