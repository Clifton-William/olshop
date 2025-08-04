@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h1>Tambah Produk Baru</h1>

    @if (session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif


    @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
            <strong>Oops! Ada yang salah:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="/produk/tambah" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Nama Produk</label><br>
            <input type="text" name="nama" value="{{ old('nama') }}"
                style="border: 1px solid {{ $errors->has('nama') ? 'red' : '#ccc' }};">
        </div>

        <div>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi"></textarea>
        </div>

        <div>
            <label>Harga (Rp)</label><br>
            <input type="number" name="harga" value="{{ old('harga') }}"
                style="border: 1px solid {{ $errors->has('harga') ? 'red' : '#ccc' }};">
        </div>

        <div>
            <label>Gambar Produk</label><br>
            <input type="file" name="gambar" style="border: 1px solid {{ $errors->has('gambar') ? 'red' : '#ccc' }};">
        </div>

        <button type="submit">Simpan</button>
        <a href="/produk">Kembali</a>
    </form>

@endsection
