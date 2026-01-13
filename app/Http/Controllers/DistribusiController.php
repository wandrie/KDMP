<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Distribusi;
use Illuminate\Http\Request;

class DistribusiController extends Controller
{
    public function index()
    {
        $products = Product::all();

        $distribusi = Distribusi::with('product')->get();

        return view('distribusi.index', compact('products', 'distribusi'));
    }
    public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'jumlah' => 'required|numeric|min:1',
        'tujuan' => 'required|string|max:255',
        'tanggal' => 'required|date',
        'status' => 'required|in:Proses,Terkirim,Diterima',
    ]);

    $product = Product::findOrFail($request->product_id);

    // Simpan data
    Distribusi::create([
        'product_id' => $request->product_id,
        'jumlah' => $request->jumlah,
        'tujuan' => $request->tujuan,
        'tanggal' => $request->tanggal,
        'status' => $request->status,
    ]);

    // Update Stok
    if ($request->status == 'Terkirim') {
        if ($product->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi untuk pengiriman.');
        }
    // Proses pengurangan stok
        $product->decrement('stok', $request->jumlah);

    // Jika status 'Diterima', tambah stok
    } elseif ($request->status == 'Diterima') {
        $product->increment('stok', $request->jumlah);
    }
    return redirect()->back()->with('success', 'Data berhasil disimpan dan stok telah diperbarui.');
}
};
