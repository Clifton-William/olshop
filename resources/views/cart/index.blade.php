@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-center fw-bold" style="color: #E05F1D;">Keranjang Belanja</h1>

    @if (session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @if (count($cart) > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $id => $item)
                        <tr>
                            <td>{{ $item['nama'] }}</td>
                            <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td class="text-center">{{ $item['quantity'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form action="/cart/checkout" method="GET" class="text-end mt-3">
            <button type="submit" class="btn btn-success">Checkout</button>
        </form>
    @else
        <div class="alert alert-info text-center">
            Keranjang masih kosong.
        </div>
    @endif
</div>
@endsection
