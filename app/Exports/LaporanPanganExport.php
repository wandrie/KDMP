<?php

namespace App\Exports;
use App\Exports\StokPanganExport;
use App\Exports\RiwayatDistribusiExport;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanPanganExport implements WithMultipleSheets
{
    protected $start, $end;

    // Constructor untuk menangkap tanggal dari Controller
    public function __construct($start = null, $end = null) {
        $this->start = $start;
        $this->end = $end;
    }

    public function sheets(): array {
        return [
            new StokPanganExport(),
            // Kirim tanggal ke sheet Distribusi
            new RiwayatDistribusiExport($this->start, $this->end),
        ];
    }
}
