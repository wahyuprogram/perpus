@extends('layouts.app')
@section('title', 'Data User - Pustakaan')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0" style="color: var(--pink-primary);">Daftar Pengguna Sistem</h3>
        <a href="{{ route('user.create') }}" class="btn btn-pink shadow-sm">+ Tambah User</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-custom text-center">
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $u)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $u->name }}</td>
                    <td>{{ $u->username }}</td>
                    <td class="text-center">
                        @php
                            $roleClass = match($u->role) {
                                'admin' => 'bg-danger',
                                'petugas' => 'bg-info text-white',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $roleClass }} px-3 py-2">{{ strtoupper($u->role) }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('user.edit', $u->id) }}" class="btn btn-warning btn-sm shadow-sm">Edit</a>
                        @if($u->id != Auth::id())
                        <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm shadow-sm">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">Belum ada data pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection