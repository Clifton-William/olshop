@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="container py-4">

        <h1 class="mb-4 text-center text-uppercase fw-bold" style="color: #E05F1D;">Daftar Produk</h1>

        @auth
            @if (Auth::user()->is_admin)
                <div class="text-end mb-3">
                    <a href="/produk/tambah" class="btn" style="background-color: #E05F1D; color: white;">+ Tambah Produk</a>
                </div>
            @endif
        @endauth

        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Pencarian -->
        <form action="/produk" method="GET" class="row g-2 mb-4 justify-content-center">
            <div class="col-md-4">
                <input type="text" name="cari" class="form-control" placeholder="Cari produk..." value="{{ request('cari') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-secondary">Cari</button>
            </div>
        </form>

        @if ($produk->total() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $item)
                            <tr>
                                <td class="text-center" style="width: 100px;">
                                    @if ($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid rounded" style="max-height: 80px;">
                                    @else
                                        <span class="text-muted fst-italic">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @auth
                                        @if (Auth::user()->is_admin)
                                            <a href="/produk/edit/{{ $item->id }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                                            <a href="/produk/hapus/{{ $item->id }}" onclick="return confirm('Hapus produk ini?')" class="btn btn-sm btn-danger mb-1">Hapus</a>
                                        @else
                                            <form action="/cart/add/{{ $item->id }}" method="POST" class="d-inline-block">
                                                @csrf
                                                <button type="submit" class="btn btn-sm" style="background-color: #E05F1D; color: white;">
                                                    Tambah ke Keranjang
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $produk->withQueryString()->links() }}
            </div>
        @else
            <div class="alert alert-info text-center">Tidak ada produk tersedia.</div>
        @endif
    </div>
@endsection













{{--
<div>
    @extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <h1 class="mb-4">Daftar Produk</h1>

    <a href="/produk/tambah" class="btn btn-primary mb-3">+ Tambah Produk</a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Pencarian -->
    <form action="/produk" method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="cari" class="form-control" placeholder="Cari produk..." value="{{ request('cari') }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-secondary">Cari</button>
        </div>
    </form>

    @if ($produk->total() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produk as $item)
                        <tr>
                            <td style="width: 100px;">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid rounded">
                                @else
                                    <em>Tidak ada gambar</em>
                                @endif
                            </td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>Rp {{ number_format($item->harga) }}</td>
                            <td>
                                <a href="/produk/edit/{{ $item->id }}" class="btn btn-sm btn-warning">Edit</a>
                                <a href="/produk/hapus/{{ $item->id }}" onclick="return confirm('Hapus produk ini?')" class="btn btn-sm btn-danger">Hapus</a>

                                <form action="/cart/add/{{ $item->id }}" method="POST" class="d-inline-block mt-1">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">🛒 Tambah ke Keranjang</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $produk->withQueryString()->links() }}
        </div>
    @else
        <div class="alert alert-info">Tidak ada produk tersedia.</div>
    @endif
@endsection

</div> --}}
