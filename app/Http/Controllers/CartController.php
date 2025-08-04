<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{


public function index()
{
    $cart = session()->get('cart', []);
    return view('cart.index', compact('cart'));
}

public function add($id)
{
    $product = Product::findOrFail($id);
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            'nama' => $product->nama,
            'harga' => $product->harga,
            'quantity' => 1,
        ];
    }

    session()->put('cart', $cart);
    return redirect('/cart')->with('success', 'Produk ditambahkan ke keranjang!');
}

public function checkoutForm()
{
    $cart = session()->get('cart', []);
    return view('cart.checkout', compact('cart'));
}

public function checkout(Request $request)
{
    $cart = session()->get('cart', []);

    if (!$cart || count($cart) == 0) {
        return redirect('/cart')->with('error', 'Keranjang kosong');
    }

    $total = 0;
    foreach ($cart as $item) {
        $total += $item['harga'] * $item['quantity'];
    }

    $order = Order::create([
        'user_id' => auth()->id(),
        'total_price' => $total
    ]);

    foreach ($cart as $id => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $id,
            'quantity' => $item['quantity'],
            'price' => $item['harga'],
        ]);
    }

    session()->forget('cart');
    return redirect('/')->with('success', 'Checkout berhasil! Pesanan telah disimpan.');
}


}
