@extends('layouts.app')

@section('title', 'Tambah Buku - Perpus Wahyu')

@section('content')
<div class="card" style="max-width: 600px; margin: auto;">
    <h2>Tambah Buku Baru</h2>
    
    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 10px;">
            <label>Judul Buku</label>
            <input type="text" name="judul" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 10px;">
            <label>Kategori</label>
            <select name="kategori_id" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Penulis</label>
            <input type="text" name="penulis" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label>Penerbit</label>
            <input type="text" name="penerbit" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
            <div style="flex: 1;">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div style="flex: 1;">
                <label>Stok Buku</label>
                <input type="number" name="stok" required min="0" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Deskripsi Buku</label>
            <textarea name="deskripsi" rows="4" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        </div>
        
        <button type="submit" class="btn-merah">Simpan Buku</button>
        <a href="{{ route('buku.index') }}" style="margin-left: 10px; color: #666; text-decoration: none;">Batal</a>
    </form>
</div>
@endsection