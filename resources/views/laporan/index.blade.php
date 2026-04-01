@extends('layouts.app')
@section('title', 'Laporan Peminjaman')
@section('content')
<div class="card card-custom p-4">
    <h3 class="fw-bold mb-4 d-print-none" style="color: var(--pink-primary);">Laporan Peminjaman</h3>
    <h3 class="fw-bold mb-4 d-none d-print-block text-center">Laporan Peminjaman Pustakaan</h3>

    <div class="p-3 bg-light rounded border mb-4 d-print-none">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select shadow-sm">
                    <option value="">Semua</option>
                    <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                    <option value="kembali" {{ request('status')=='kembali'?'selected':'' }}>Kembali</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Dari Tgl</label>
                <input type="date" name="tgl_awal" class="form-control shadow-sm" value="{{ request('tgl_awal') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Sampai Tgl</label>
                <input type="date" name="tgl_akhir" class="form-control shadow-sm" value="{{ request('tgl_akhir') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-pink w-100">Filter</button>
                <button type="button" class="btn btn-secondary w-100" onclick="window.print()">Print</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-custom text-center">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $index => $p)
                <tr>
                    <td class="text-center">{{ $peminjamans->firstItem() + $index }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->buku->judul }}</td>
                    <td class="text-center">{{ $p->tgl_peminjaman ?? '-' }}</td>
                    <td class="text-center">{{ $p->tgl_dikembalikan ?? '-' }}</td>
                    <td class="text-center"><b>{{ strtoupper($p->status) }}</b></td>
                    <td class="text-end">Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Data tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4 d-print-none">
        {{ $peminjamans->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection