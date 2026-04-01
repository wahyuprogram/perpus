<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pustakaan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --pink-primary: #e83e8c; 
            --pink-hover: #d63384;
            --pink-bg: #fff0f5; 
        }
        body { background-color: var(--pink-bg); font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background-color: var(--pink-primary); box-shadow: 0 4px 6px rgba(232, 62, 140, 0.2); }
        .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: white !important; font-weight: 500; }
        .navbar-custom .nav-link:hover { color: #ffe4e1 !important; }
        .card-custom { border: none; border-top: 4px solid var(--pink-primary); border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
        .btn-pink { background-color: var(--pink-primary); color: white; border: none; }
        .btn-pink:hover { background-color: var(--pink-hover); color: white; }
        .table-custom thead { background-color: var(--pink-primary); color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ Auth::user()->role == 'pengguna' ? route('katalog') : route('dashboard') }}">
            📚 Pustakaan
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'petugas')
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('buku.index') }}">Buku</a></li>
                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('user.index') }}">User</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ route('peminjaman.index') }}">Peminjaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('laporan.index') }}">Laporan</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('katalog') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('koleksi.index') }}">Koleksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('peminjaman.user') }}">Riwayat</a></li>
                @endif
            </ul>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Halo, {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm text-danger fw-bold">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>