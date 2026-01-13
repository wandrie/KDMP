<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Distribusi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPanganExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        $totalStok = Product::sum('stok');
        $totalAset = Product::sum(DB::raw('stok * harga_beli'));

        $kategoriStok = Product::select('kategori', DB::raw('sum(stok) as total'))
                        ->groupBy('kategori')
                        ->get();

        return view('laporan.index', compact('totalStok', 'totalAset', 'kategoriStok'));
    }

    public function export(Request $request)
{
    $periode = $request->get('periode', 'all');
    $format = $request->get('format', 'pdf');

    $startDate = null;
    $endDate = Carbon::now();

    if ($periode == 'harian') {
        $startDate = Carbon::today();
    } elseif ($periode == 'mingguan') {
        $startDate = Carbon::now()->startOfWeek();
    } elseif ($periode == 'tahunan') {
        $startDate = Carbon::now()->startOfYear();
    }

    $products = Product::all();
    $totalAset = Product::sum(DB::raw('stok * harga_beli'));

    $query = Distribusi::with('product')->latest();

    if ($periode !== 'all' && $startDate) {
        $query->whereDate('created_at', '>=', $startDate->format('Y-m-d'))
              ->whereDate('created_at', '<=', $endDate->format('Y-m-d'));
    }

    $distributions = $query->get();
    // ke Excel
    if ($format == 'excel') {
        return Excel::download(new LaporanPanganExport($startDate, $endDate), "laporan-{$periode}.xlsx");
    }

    // ke PDF
    $pdf = Pdf::loadView('laporan.pdf', compact('products', 'distributions', 'totalAset', 'periode'));
    return $pdf->setPaper('a4', 'portrait')->download("laporan-{$periode}.pdf");
}
}
