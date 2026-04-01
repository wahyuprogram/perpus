@extends('layouts.app')
@section('title', 'Kelola Peminjaman')
@section('content')
<div class="card card-custom p-4">
    <h3 class="fw-bold mb-4" style="color: var(--pink-primary);">Kelola Peminjaman</h3>
    <div class="table-responsive">
        <table class="table table-hover align-middle table-bordered">
            <thead class="table-custom text-center">
                <tr>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tenggat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $p)
                <tr>
                    <td><b>{{ $p->user->name }}</b></td>
                    <td>{{ $p->buku->judul }}</td>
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
                        <span class="badge {{ $badge }} px-3">{{ strtoupper($p->status) }}</span>
                    </td>
                    <td class="text-center">
                        @if($p->status == 'menunggu')
                            <form action="{{ route('peminjaman.konfirmasi', $p->id) }}" method="POST" class="d-inline">
                                @csrf <input type="hidden" name="aksi" value="setuju">
                                <button type="submit" class="btn btn-pink btn-sm">Terima</button>
                            </form>
                            <form action="{{ route('peminjaman.konfirmasi', $p->id) }}" method="POST" class="d-inline">
                                @csrf <input type="hidden" name="aksi" value="tolak">
                                <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                        @elseif($p->status == 'dipinjam')
                            <form action="{{ route('peminjaman.kembali', $p->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>
                        @elseif($p->status == 'kembali')
                            <small class="text-muted">Denda: Rp {{ number_format($p->denda,0,',','.') }}</small>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection