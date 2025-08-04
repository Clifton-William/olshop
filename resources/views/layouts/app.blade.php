<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Olshop - @yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            padding-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <header class="mb-4">
            <h2 class="mb-3">🛒 Olshop</h2>

            <!-- Navigasi -->
            <nav class="nav nav-pills mb-3 flex-wrap">
                <a class="nav-link" href="/home">Home</a>
                <a class="nav-link" href="/tentang">Tentang</a>
                <a class="nav-link" href="/kontak">Kontak</a>
                <a class="nav-link" href="/produk">Produk</a>
                <a class="nav-link" href="/riwayat">Riwayat Belanja</a>
                <a class="nav-link" href="/cart">Keranjang</a>

                @auth
                    @if (Auth::user()->is_admin)
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    @endif
                @endauth
            </nav>

            <!-- Area Login/Logout -->
            <div class="mb-3">
                @auth
                    <span class="me-2">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                    <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                @endguest
            </div>

            <hr>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="mt-4">
            <hr>
            <p class="text-center text-muted">&copy; 2025 Olshop</p>
        </footer>
    </div>

    <!-- Bootstrap JS (opsional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
