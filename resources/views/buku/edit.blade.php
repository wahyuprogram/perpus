@extends('layouts.app')

@section('title', 'Edit Buku - Perpus Wahyu')

@section('content')
<div class="card" style="max-width: 600px; margin: auto;">
    <h2>Edit Buku</h2>
    
    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 10px;">
            <label>Judul Buku</label>
            <input type="text" name="judul" value="{{ $buku->judul }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 10px;">
            <label>Kategori</label>
            <select name="kategori_id" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ $buku->kategori_id == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Penulis</label>
            <input type="text" name="penulis" value="{{ $buku->penulis }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label>Penerbit</label>
            <input type="text" name="penerbit" value="{{ $buku->penerbit }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
            <div style="flex: 1;">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div style="flex: 1;">
                <label>Stok Buku</label>
                <input type="number" name="stok" value="{{ $buku->stok }}" required min="0" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Deskripsi Buku</label>
            <textarea name="deskripsi" rows="4" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">{{ $buku->deskripsi }}</textarea>
        </div>
        
        <button type="submit" class="btn-merah">Update Buku</button>
        <a href="{{ route('buku.index') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Batal</a>
    </form>
</div>
@endsection