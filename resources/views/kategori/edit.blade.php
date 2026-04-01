@extends('layouts.app')

@section('title', 'Edit Kategori - Perpus Wahyu')

@section('content')
<div class="card" style="max-width: 500px; margin: auto;">
    <h2>Edit Kategori</h2>
    
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" required autofocus>
        </div>
        
        <button type="submit" class="btn-merah">Update Kategori</button>
        <a href="{{ route('kategori.index') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Batal</a>
    </form>
</div>
@endsection