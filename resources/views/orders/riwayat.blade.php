@extends('layouts.app')

@section('title', 'Riwayat Belanja')

@section('content')
    <h1>Riwayat Belanja</h1>

    @if ($orders->count() > 0)
        @foreach ($orders as $order)
            <div style="margin-bottom: 20px; padding: 10px; border: 1px solid #ccc;">
                <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

                <table border="1" cellpadding="5">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product->nama }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endforeach
    @else
        <p>Kamu belum pernah berbelanja.</p>
    @endif
@endsection
