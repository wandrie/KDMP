@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-primary mb-0">Manajemen Stok Pangan</h5>
            <button class="btn btn-sm btn-primary-custom text-white" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah Data
            </button>
        </div>
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Harga Jual</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $p)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $p->kode_barang }}</span></td>
                            <td>{{ $p->nama_barang }}</td>
                            <td>{{ $p->stok }} {{ $p->satuan }}</td>
                            <td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-white" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $p->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form action="{{ route('pangan.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Data Pangan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('pangan.update', $p->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Nama Barang</label>
                                                <input type="text" name="nama_barang" class="form-control"
                                                    value="{{ $p->nama_barang }}" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label>Kategori</label>
                                                    <select name="kategori" class="form-select" required>
                                                        <option value="" selected disabled>-- Pilih Kategori --
                                                        </option>
                                                        <option value="Sembako">Sembako</option>
                                                        <option value="Daging">Daging</option>
                                                        <option value="Sayuran">Sayuran</option>
                                                        <option value="Pupuk">Pupuk</option>
                                                        <option value="Bibit">Bibit</option>
                                                        <option value="Gas">Gas</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label>Stok</label>
                                                    <input type="number" name="stok" class="form-control"
                                                        value="{{ $p->stok }}" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label>Harga Beli</label>
                                                    <input type="number" name="harga_beli" class="form-control"
                                                        value="{{ $p->harga_beli }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label>Harga Jual</label>
                                                    <input type="number" name="harga_jual" class="form-control"
                                                        value="{{ $p->harga_jual }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Pangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ url('/produk') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" placeholder="masukkan nama barang"
                                required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    <option value="Sembako">Sembako</option>
                                    <option value="Daging">Daging</option>
                                    <option value="Sayuran">Sayuran</option>
                                    <option value="Pupuk">Pupuk</option>
                                    <option value="Bibit">Bibit</option>
                                    <option value="Gas">Gas</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Satuan</label>
                                <select name="satuan" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Satuan --</option>
                                    <option value="Kg">Kg</option>
                                    <option value="Liter">Liter</option>
                                    <option value="Karung">Karung</option>
                                    <option value="Unit">Unit</option>
                                    <option value="Pack">Pack</option>
                                    <option value="Trai">Trai</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Stok Awal</label>
                                <input type="number" name="stok" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Harga Beli</label>
                                <input type="number" name="harga_beli" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Harga Jual</label>
                                <input type="number" name="harga_jual" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @include('layouts.footer')
@endsection
