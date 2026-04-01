@extends('layouts.app')

@section('title', 'Edit User - Perpus Wahyu')

@section('content')
<div class="card" style="max-width: 500px; margin: auto;">
    <h2>Edit User</h2>
    
    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
        </div>
        <div>
            <label>Username</label>
            <input type="text" name="username" value="{{ $user->username }}" required>
        </div>
        <div>
            <label>Password (Kosongkan jika tidak ingin mengubah password)</label>
            <input type="password" name="password" style="width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        <div>
            <label>Role / Hak Akses</label>
            <select name="role" required>
                <option value="pengguna" {{ $user->role == 'pengguna' ? 'selected' : '' }}>Pengguna Biasa</option>
                <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        
        <button type="submit" class="btn-merah">Update User</button>
        <a href="{{ route('user.index') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Batal</a>
    </form>
</div>
@endsection