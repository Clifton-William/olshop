<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Olshop - @yield('title')</title>

    <!-- Bootstrap CSS & Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Righteous&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }

        .container {
            flex: 1;
        }

        nav a {
            text-decoration: none;
            margin-right: 10px;
            color: #007bff;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #E05F1D;
        }

        nav a.active {
            font-weight: bold;
            color: #E05F1D !important;
        }


        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        footer {
            margin-top: auto;
        }
    </style>
</head>

<body>
    <div class="container">
        <header class="mb-4">
            <div class="header-bar">
                <h3 style="font-family: 'Righteous', cursive; color: #E05F1D;">olshop</h3>

                <!-- Area Login/Logout Kanan Atas -->
                <div>
                    @auth
                        <span class="me-2"><strong>{{ Auth::user()->name }}</strong></span>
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
            </div>

            <nav class="mt-3">
                @auth
                    @if (Auth::user()->is_admin)
                        <a href="/produk" class="{{ request()->is('produk') ? 'active' : '' }}">Produk</a>
                        <a href="{{ route('admin.dashboard') }}"
                            class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">Dashboard Admin</a>
                        <a href="{{ route('admin.pesanan') }}"
                            class="{{ request()->is('admin/pesanan') ? 'active' : '' }}">Manajemen Pesanan</a>
                    @else
                        <a href="/home" class="{{ request()->is('home') ? 'active' : '' }}">Home</a>
                        <a href="/tentang" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang</a>
                        <a href="/kontak" class="{{ request()->is('kontak') ? 'active' : '' }}">Kontak</a>
                        <a href="/produk" class="{{ request()->is('produk') ? 'active' : '' }}">Produk</a>
                        <a href="/riwayat" class="{{ request()->is('riwayat') ? 'active' : '' }}">Riwayat Belanja</a>
                        <a href="/cart" class="{{ request()->is('cart') ? 'active' : '' }}">Keranjang</a>
                    @endif
                @else
                    <a href="/home" class="{{ request()->is('home') ? 'active' : '' }}">Home</a>
                    <a href="/tentang" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang</a>
                    <a href="/kontak" class="{{ request()->is('kontak') ? 'active' : '' }}">Kontak</a>
                    <a href="/produk" class="{{ request()->is('produk') ? 'active' : '' }}">Produk</a>
                @endauth
            </nav>


            <hr>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="mt-4 text-center text-muted">
            <hr>
            <p>&copy; 2025 Olshop</p>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
