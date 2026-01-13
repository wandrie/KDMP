<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class StokPanganExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Product::all()->map(function($p) {
            return [
                'nama' => $p->nama_barang,
                'kategori' => $p->kategori,
                'stok_awal' => $p->stok_awal,
                'sisa_stok' => $p->stok,
                'satuan' => $p->satuan,
                'aset' => $p->stok * $p->harga_beli,
            ];
        });
    }

    public function headings(): array
    {
        return ['Nama Barang', 'Kategori', 'Stok Awal', 'Sisa Stok', 'Satuan', 'Aset (Rp)'];
    }

    public function title(): string
    {
        return 'Ringkasan Stok Pangan';
    }
}
