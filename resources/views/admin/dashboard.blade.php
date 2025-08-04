@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <h2>Dashboard Admin</h2>

    <div style="display: flex; gap: 20px;">
        <div style="border: 1px solid #ccc; padding: 20px;">
            <h4>Jumlah Produk</h4>
            <p><strong>{{ $jumlahProduk }}</strong> produk</p>
        </div>

        <div style="border: 1px solid #ccc; padding: 20px;">
            <h4>Jumlah Pesanan</h4>
            <p><strong>{{ $jumlahPesanan }}</strong> pesanan</p>
        </div>
    </div>
@endsection
