<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function riwayat()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        return view('orders.riwayat', compact('orders'));
    }

    public function adminIndex()
    {
        $orders = Order::with('user', 'items.product')->orderByDesc('created_at')->get();
        return view('admin.pesanan.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:proses,dikirim,selesai',
        ]);

        $order->update(['status' => $request->status]);

        return redirect('/admin/pesanan')->with('success', 'Status pesanan diperbarui.');
    }
    
}
