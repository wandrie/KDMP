<?php

namespace App\Exports;

use App\Models\Distribusi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RiwayatDistribusiExport implements FromCollection, WithHeadings, WithTitle, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return Distribusi::with('product')->latest()->get();
    }

    public function map($distribusi): array
    {
        return [
            \Carbon\Carbon::parse($distribusi->tanggal)->format('d/m/Y'),
            $distribusi->product->nama_barang,
            $distribusi->jumlah,
            $distribusi->tujuan,
            $distribusi->status,
        ];
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Barang',
            'Jumlah',
            'Tujuan/Penerima',
            'Status'
        ];
    }

    public function title(): string
    {
        return 'Riwayat Distribusi';
    }
}
