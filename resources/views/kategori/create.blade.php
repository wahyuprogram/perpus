@extends('layouts.app')

@section('title', 'Tambah Kategori - Perpus Wahyu')

@section('content')
<div class="card" style="max-width: 500px; margin: auto;">
    <h2>Tambah Kategori Baru</h2>
    
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div>
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" required autofocus>
        </div>
        
        <button type="submit" class="btn-merah">Simpan Kategori</button>
        <a href="{{ route('kategori.index') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Batal</a>
    </form>
</div>
@endsection