<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
{
    $products = Product::latest()->get();
    $totalStok = Product::sum('stok');
    $totalAset = Product::sum(DB::raw('stok * harga_beli'));

    // Hitung jumlah barang per kategori
    $jmlSembako = Product::where('kategori', 'Sembako')->count();
    $jmlSayuran = Product::where('kategori', 'Sayuran')->count();
    $jmlPupuk   = Product::where('kategori', 'Pupuk')->count();
    $jmlBibit   = Product::where('kategori', 'Bibit')->count();
    $jmlGas     = Product::where('kategori', 'Gas')->count();
    $jmlDaging   = Product::where('kategori', 'Daging')->count();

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

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|numeric',
            'satuan' => 'required',
            'kategori' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
        ]);

        $count = Product::count() + 1;
        $kode = 'PGN-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        Product::create([
            'kode_barang' => $kode,
            'nama_barang' => $request->nama_barang,
            'kategori'    => $request->kategori,
            'stok'        => $request->stok,
            'stok_awal'   => $request->stok,
            'satuan'      => $request->satuan,
            'harga_beli'  => $request->harga_beli,
            'harga_jual'  => $request->harga_jual,
        ]);

        return redirect()->back()->with('success', 'Data Pangan Berhasil Ditambahkan!');
    }
}
