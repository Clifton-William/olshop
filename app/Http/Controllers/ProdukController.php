<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
{
    $produk = Product::query();

    if ($request->has('cari') && $request->cari != '') {
        $produk->where('nama', 'like', '%' . $request->cari . '%');
    }

    $produk = $produk->orderBy('created_at', 'desc')->paginate(5);

    return view('produk', compact('produk'));
}


    public function create()
    {
        return view('produk_tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:3|max:100',
            'deskripsi' => 'nullable|max:255',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFile = null;
        if ($request->hasFile('gambar')) {
            $namaFile = $request->file('gambar')->storeAs('produk', time() . '_' . $request->file('gambar')->getClientOriginalName(), 'public');
        }

        Product::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'gambar' => $namaFile,
        ]);

        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = Product::findOrFail($id);
        return view('produk_edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $produk = Product::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $gambarBaru = $request->file('gambar')->store('produk', 'public');
            $produk->gambar = $gambarBaru;
        }

        $produk->nama = $request->nama;
        $produk->deskripsi = $request->deskripsi;
        $produk->harga = $request->harga;
        $produk->save();

        return redirect('/produk')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = Product::findOrFail($id);
        $produk->delete();

        return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
    }
}
