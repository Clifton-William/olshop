@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h1>Edit Produk</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/produk/update/{{ $produk->id }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Nama Produk</label><br>
            <input type="text" name="nama" value="{{ $produk->nama }}" required>
        </div>

        <div>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi">{{ $produk->deskripsi }}</textarea>
        </div>

        <div>
            <label>Harga (Rp)</label><br>
            <input type="number" name="harga" value="{{ $produk->harga }}" required>
        </div>

        <div>
            <label>Gambar Produk</label><br>
            @if ($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}" width="100"><br>
            @endif
            <input type="file" name="gambar">
            <p><small>Kosongkan jika tidak ingin mengubah gambar</small></p>
        </div>

        <button type="submit">Update</button>
        <a href="/produk">Batal</a>
    </form>
@endsection
