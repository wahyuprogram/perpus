@extends('layouts.app')

@section('title', 'Tambah User - Perpus Wahyu')

@section('content')
<div class="card" style="max-width: 500px; margin: auto;">
    <h2>Tambah User Baru</h2>
    
    <form action="{{ route('user.store') }}" method="POST">
        @csrf
        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        <div>
            <label>Role / Hak Akses</label>
            <select name="role" required>
                <option value="pengguna">Pengguna Biasa</option>
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        
        <button type="submit" class="btn-merah">Simpan User</button>
        <a href="{{ route('user.index') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Batal</a>
    </form>
</div>
@endsection