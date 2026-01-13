<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua data produk
        $products = Product::latest()->get();

        // Hitung total stok dan total aset
        $totalStok = Product::sum('stok');
        $totalAset = Product::sum(DB::raw('stok * harga_beli'));

        // Hitung data untuk statistik kategori produk
        $jmlSembako = Product::where('kategori', 'Sembako')->sum('stok');
        $jmlSayuran = Product::where('kategori', 'Sayuran')->sum('stok');
        $jmlPupuk   = Product::where('kategori', 'Pupuk')->sum('stok');
        $jmlBibit    = Product::where('kategori', 'Bibit')->sum('stok');
        $jmlGas     = Product::where('kategori', 'Gas')->sum('stok');
        $jmlDaging   = Product::where('kategori', 'Daging')->sum('stok');

        // Kirim variabel ke view dashboard
        return view('dashboard', compact(
            'products',
            'totalStok',
            'totalAset',
            'jmlSembako',
            'jmlSayuran',
            'jmlPupuk',
            'jmlBibit',
            'jmlGas',
            'jmlDaging'
        ));
    }
}
