@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4">
                <h6 class="text-muted fw-bold mb-3"><i class="fas fa-filter me-2"></i>Filter & Download Laporan</h6>

                <form action="{{ route('laporan.export') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small text-muted">Pilih Periode Waktu:</label>
                            <select name="periode" class="form-select border-0 bg-light">
                                <option value="all">Semua Data (Seluruh Waktu)</option>
                                <option value="harian">Hari Ini</option>
                                <option value="mingguan">Minggu Ini</option>
                                <option value="tahunan">Tahun Ini ({{ date('Y') }})</option>
                            </select>
                        </div>

                        <div class="col-md-6 d-grid">
                            <button type="submit" name="format" value="pdf" class="btn btn-danger">
                                <i class="fas fa-file-pdf me-2"></i> Export ke PDF
                            </button>
                        </div>
                        <div class="col-md-6 d-grid">
                            <button type="submit" name="format" value="excel" class="btn btn-success">
                                <i class="fas fa-file-excel me-2"></i> Export ke Excel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4 text-center h-100 d-flex flex-column justify-content-center">
                <p class="text-muted mb-1">Total Nilai Aset Pangan Saat Ini</p>
                <h1 class="fw-bold text-success">Rp {{ number_format($totalAset, 0, ',', '.') }}</h1>
                <small class="text-muted italic">*Berdasarkan stok saat ini</small>
            </div>
        </div>
    </div>

    @include('layouts.footer')
@endsection
