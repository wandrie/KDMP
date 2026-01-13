@extends('layouts.app')
@section('content')
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-stat bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Item Pangan</p>
                        <h3 class="fw-bold">{{ $products->count() }}</h3>
                    </div>
                    <div class="icon bg-primary text-white p-3 rounded">
                        <i class="fas fa-cubes fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Stok (Unit)</p>
                        <h3 class="fw-bold">{{ $totalStok }}</h3>
                    </div>
                    <div class="icon bg-success text-white p-3 rounded">
                        <i class="fas fa-layer-group fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Estimasi Aset</p>
                        <h3 class="fw-bold">Rp {{ number_format($totalAset, 0, ',', '.') }}</h3>
                    </div>
                    <div class="icon bg-warning text-white p-3 rounded">
                        <i class="fas fa-wallet fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Stok Pangan Terkini</h6>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Stok</th>
                                    <th>Harga Jual</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $p)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $p->kode_barang }}</span></td>
                                        <td>{{ $p->nama_barang }}</td>
                                        <td>{{ $p->stok }} {{ $p->satuan }}</td>
                                        <td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($p->stok < 10)
                                                <span class="badge bg-danger">Kritis</span>
                                            @else
                                                <span class="badge bg-success">Aman</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Belum ada data pangan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Kategori</h6>
                </div>
                <div class="card-body">
                    <canvas id="stockChart" data-sembako="{{ $jmlSembako }}" data-sayuran="{{ $jmlSayuran }}"
                        data-pupuk="{{ $jmlPupuk }}" data-bibit="{{ $jmlBibit }}" data-gas="{{ $jmlGas }}"
                        data-daging="{{ $jmlDaging }}">
                    </canvas>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
@endsection
