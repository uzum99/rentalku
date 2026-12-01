<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RentalKu')</title>
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background:#f5f7fb; }
        .navbar-brand { font-weight:700; letter-spacing:.2px; }
        .card { border:0; box-shadow:0 2px 12px rgba(20,40,80,.06); }
        .product-img { height:170px; object-fit:cover; background:#e9ecef; }
        .table th { white-space:nowrap; }
        @media print { .no-print { display:none !important; } body { background:#fff; } }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary no-print">
    <div class="container">
        <a class="navbar-brand" href="{{ route('katalog') }}">RentalKu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('katalog') }}">Katalog</a>
                @auth
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('barang.index') }}">Data Barang</a>
                    <a class="nav-link" href="{{ route('transaksi.index') }}">Transaksi</a>
                @endauth
            </div>
            <div class="navbar-nav ms-auto">
                @guest
                    <a class="btn btn-light btn-sm" href="{{ route('login') }}">Login Petugas</a>
                @else
                    <span class="navbar-text text-white me-3">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">@csrf
                        <button class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><strong>Periksa kembali input:</strong>
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
