@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <h1>Daftar Produk</h1>

    <a href="/produk/tambah">+ Tambah Produk</a>
    <br><br>

    @if (session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

<!-- Form Pencarian -->
<form action="/produk" method="GET" style="margin-bottom: 15px;">
    <input type="text" name="cari" placeholder="Cari produk..." value="{{ request('cari') }}">
    <button type="submit">Cari</button>
</form>


@if ($produk->total() > 0)
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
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
                        <td>
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" width="80">
                            @else
                                (tidak ada gambar)
                            @endif
                        </td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>Rp {{ number_format($item->harga) }}</td>
                        <td>
                        <td>
                            <a href="/produk/edit/{{ $item->id }}">Edit</a> |
                            <a href="/produk/hapus/{{ $item->id }}"
                                onclick="return confirm('Hapus produk ini?')">Hapus</a>

                            <form action="/cart/add/{{ $item->id }}" method="POST" style="margin-top: 5px;">
                                @csrf
                                <button type="submit">🛒 Tambah ke Keranjang</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
<div style="margin-top: 20px;">
    {{ $produk->withQueryString()->links() }}
</div>


    @else
        <p>Tidak ada produk tersedia.</p>
    @endif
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
