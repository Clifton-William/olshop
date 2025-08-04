@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@section('content')
    <h1>Manajemen Pesanan</h1>

    @foreach ($orders as $order)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:20px;">
            <p><strong>User:</strong> {{ $order->user->name }}</p>
            <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

            <form action="{{ route('pesanan.update', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="status">
                    <option value="proses" {{ $order->status == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </form>

            <ul>
                @foreach ($order->items as $item)
                    <li>{{ $item->product->nama }} (x{{ $item->quantity }}) - Rp
                        {{ number_format($item->price, 0, ',', '.') }}</li>
                @endforeach
            </ul>
        </div>
    @endforeach
@endsection
