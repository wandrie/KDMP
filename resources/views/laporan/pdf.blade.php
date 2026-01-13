<!DOCTYPE html>
<html>

<head>
    <title>Laporan Koperasi Desa</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2 style="margin:0;">KOPERASI DESA MERAH PUTIH</h2>
        <p style="margin:5px;">Sistem Ketahanan Pangan - Kecamatan Masbagik</p>
        <p>Periode Laporan: <strong>{{ ucfirst($periode) }}</strong></p>
        <small>Tanggal Cetak: {{ date('d/m/Y H:i') }}</small>
    </div>

    <div class="section-title">I. Ringkasan Stok Pangan</div>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Nama Barang</th>
                <th>Stok Awal</th>
                <th>Sisa Stok</th>
                <th>Satuan</th>
                <th>Nilai Aset</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->kategori }}</td>
                    <td>{{ $p->nama_barang }}</td>
                    <td style="text-align:center">{{ $p->stok_awal }}</td>
                    <td style="text-align:center; font-weight:bold;">{{ $p->stok }}</td>
                    <td>{{ $p->satuan }}</td>
                    <td>Rp {{ number_format($p->stok * $p->harga_beli, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="section-title">II. Riwayat Distribusi & Transaksi</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Tujuan/Penerima</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($distributions as $d)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($d->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $d->product->kategori }}</td>
                    <td>{{ $d->product->nama_barang }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>{{ $d->tujuan }}</td>
                    <td>{{ $d->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center">Tidak ada data transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center;">
        <p>Masbagik, {{ date('d F Y') }}</p>
        <p style="margin-top: 60px;"><strong>( Ketua Koperasi )</strong></p>
    </div>
</body>

</html>
