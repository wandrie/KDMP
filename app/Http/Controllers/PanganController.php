<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PanganController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('pangan.index', compact('products'));
    }

    // Fungsi Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|numeric',
            'kategori' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->back()->with('success', 'Data pangan berhasil diperbarui!');
    }

    // Fungsi Hapus Data
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Data pangan berhasil dihapus!');
    }
}
