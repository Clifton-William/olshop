@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1>Checkout</h1>

    @if(count($cart) > 0)
        <table border="1" cellpadding="5">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
            @php $total = 0; @endphp
            @foreach($cart as $item)
                @php
                    $subtotal = $item['harga'] * $item['quantity'];
                    $total += $subtotal;
                @endphp
                <tr>
                    <td>{{ $item['nama'] }}</td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <form action="{{ route('cart.checkout') }}" method="POST">
    @csrf
    <button type="submit">Selesaikan Pesanan</button>
</form>

    @else
        <p>Keranjang masih kosong.</p>
    @endif
@endsection
