<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order; // jika kamu sudah punya model Order

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahProduk = Product::count();
        $jumlahPesanan = Order::count();
        // jika belum ada Order, bisa dikosongkan dulu atau disimulasikan

        return view('admin.dashboard', compact('jumlahProduk', 'jumlahPesanan'));
    }
}
