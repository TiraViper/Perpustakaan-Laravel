<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title_head', 'Laravel App')</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <style>
        body {
            background-color: #f1f8ff;
        }

        .navbar {
            background-color: #c8e6c9 !important;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .navbar .navbar-brand,
        .navbar .nav-link {
            color: #2e7d32 !important;
            font-weight: 600;
        }

        .navbar-nav .nav-item {
            margin-left: 40px;
        }

        .nav-link:hover {
            color: #81c784 !important;
        }

        .nav-link.active {
            border-bottom: 2px solid #81c784;
        }

        .card-header {
            background-color: #7ebaff;
            color: #e3f2fd;
        }

        .table th {
            background-color: #ffaed1;
            color: #ffffff;
        }

        a.btn {
            font-weight: bold;
        }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}" href="{{ url('siswa') }}">Siswa</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('penerbit*') ? 'active' : '' }}" href="{{ url('penerbit') }}">Penerbit</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('penulis*') ? 'active' : '' }}" href="{{ url('penulis') }}">Penulis</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('petugas*') ? 'active' : '' }}" href="{{ url('petugas') }}">Petugas</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('buku*') ? 'active' : '' }}" href="{{ url('buku') }}">Buku</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pinjam*') ? 'active' : '' }}" href="{{ url('pinjam') }}">Peminjaman</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        @hasSection('title_content')
            <h3 class="mb-4 fw-bold text-center">
                @yield('title_content')
            </h3>
        @endif
        @yield('content')
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
