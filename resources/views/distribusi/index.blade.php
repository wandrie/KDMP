@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="fw-bold text-primary"><i class="fas fa-truck-loading me-2"></i>Distribusi Pangan</h4>
            <p class="text-muted">Kelola alur keluar masuk barang koperasi desa.</p>
        </div>

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2 text-warning"></i>Input Transaksi Baru</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ url('/distribusi') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Pilih Barang</label>
                            <select name="product_id" class="form-select shadow-none" required>
                                <option value="" selected disabled>-- Pilih Produk --</option>
                                @foreach ($products as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama_barang }} (Sisa: {{ $p->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control shadow-none" placeholder="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Tujuan/Penerima</label>
                            <input type="text" name="tujuan" class="form-control shadow-none"
                                placeholder="Stok Toko/Dusun/Warga" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Tanggal Distribusi</label>
                            <input type="date" name="tanggal" class="form-control shadow-none"
                                value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status Transaksi</label>
                            <select name="status" class="form-select shadow-none" required>
                                <option value="Proses">Proses (Stok Tetap)</option>
                                <option value="Terkirim">Terkirim (Stok Berkurang)</option>
                                <option value="Diterima">Diterima (Stok Bertambah)</option>
                            </select>
                        </div>
                        <div class="col-md-12 mt-4">
                            <button type="submit" class="btn btn-warning w-100 fw-bold text-white shadow-sm">
                                <i class="fas fa-save me-2"></i>Catat Distribusi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary py-3">
                <h6 class="mb-0 fw-bold text-white"><i class="fas fa-history me-2"></i>Riwayat Transaksi Distribusi</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Tujuan</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($distribusi as $d)
                                <tr>
                                    <td class="ps-4">{{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}</td>
                                    <td class="fw-bold">{{ $d->product->nama_barang }}</td>
                                    <td>{{ $d->jumlah }} <small class="text-muted">{{ $d->product->satuan }}</small></td>
                                    <td>{{ $d->tujuan }}</td>
                                    <td class="text-center">
                                        <span
                                            class="badge rounded-pill px-3 py-2 {{ $d->status == 'Terkirim' ? 'bg-danger' : ($d->status == 'Diterima' ? 'bg-success' : 'bg-warning text-dark') }}">
                                            {{ $d->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Belum ada data transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')
@endsection
