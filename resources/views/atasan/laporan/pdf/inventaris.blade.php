<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris</title>
    <style>
        {!! file_get_contents(resource_path('views/atasan/laporan/pdf/styles/base.css')) !!} {!! file_get_contents(resource_path('views/atasan/laporan/pdf/styles/inventaris.css')) !!}
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/btb.png') }}" alt="Logo" class="logo-left">
        <img src="{{ public_path('images/Logo BTC.png') }}" alt="Logo" class="logo-right">
        <div class="title">
            <h2>Laporan Inventaris {{ !empty($periodeLabel) ? $periodeLabel : 'Semua Periode' }}</h2>
            <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nama">Nama Barang</th>
                <th class="col-kategori">Kategori</th>
                <th class="col-jumlah">Jml</th>
                <th class="col-kondisi">Kondisi</th>
                <th class="col-status">Status</th>
                <th class="col-tanggal">Tgl Beli</th>
                <th class="col-spesifikasi">Spesifikasi</th>
                <th class="col-keterangan">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $index => $barang)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $barang->nama_barang ?? '-' }}</td>
                    <td>{{ $barang->kategori_barang ?? '-' }}</td>
                    <td>{{ $barang->jumlah ?? '-' }}</td>
                    <td>{{ ucfirst($barang->kondisi ?? '-') }}</td>
                    <td>{{ ucfirst($barang->status_kepemilikan ?? '-') }}</td>
                    <td>{{ $barang->tanggal_beli ? \Carbon\Carbon::parse($barang->tanggal_beli)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-left">{{ $barang->spesifikasi ?? '-' }}</td>
                    <td class="text-left">{{ $barang->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px;">
                        <em>Tidak ada data inventaris untuk periode ini.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
