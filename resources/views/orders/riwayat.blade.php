@extends('layouts.app')

@section('title', 'Riwayat Belanja')

@section('content')
    <div class="container py-4">
        <h1 class="mb-4 text-center fw-bold" style="color: #E05F1D;">Riwayat Belanja</h1>

        @if ($orders->count() > 0)
            @foreach ($orders as $order)
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Pesanan pada {{ $order->created_at->format('d M Y H:i') }}</h5>
                        <p class="card-text"><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product->nama }}</td>
                                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-info text-center">
                Kamu belum pernah berbelanja.
            </div>
        @endif
    </div>
@endsection
