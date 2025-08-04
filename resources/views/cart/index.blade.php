@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <h1>Keranjang Belanja</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (count($cart) > 0)
        <table border="1" cellpadding="5">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
            </tr>
            @foreach ($cart as $id => $item)
                <tr>
                    <td>{{ $item['nama'] }}</td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>{{ $item['quantity'] }}</td>
                </tr>
            @endforeach
            @if (count($cart) > 0)
                <form action="/cart/checkout" method="GET">
                    <button type="submit">Checkout</button>
                </form>
            @endif
        </table>
    @else
        <p>Keranjang masih kosong.</p>
    @endif
@endsection
