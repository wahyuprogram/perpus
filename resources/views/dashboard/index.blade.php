@extends('layouts.app')

@section('title', 'Dashboard - Perpus Wahyu')

@section('content')
<div class="card">
    <h2>Selamat Datang di Dashboard {{ ucfirst(Auth::user()->role) }}</h2>
    <p>Gunakan menu navigasi berwarna merah di atas untuk mengelola data perpustakaan.</p>
</div>
@endsection