<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        {!! file_get_contents(resource_path('views/atasan/laporan/pdf/styles/base.css')) !!} {!! file_get_contents(resource_path('views/atasan/laporan/pdf/styles/transaksi.css')) !!}
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/btb.png') }}" alt="Logo" class="logo-left">
        <img src="{{ public_path('images/Logo BTC.png') }}" alt="Logo" class="logo-right">
        <div class="title">
            <h2>Laporan Transaksi {{ !empty($periodeLabel) ? $periodeLabel : 'Semua Periode' }}</h2>
            <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-tanggal">Tanggal</th>
                <th class="col-jenis">Jenis</th>
                <th class="col-kategori">Kategori</th>
                <th class="col-nominal">Nominal</th>
                <th class="col-deskripsi">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $index => $transaksi_item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $transaksi_item->tanggal ? \Carbon\Carbon::parse($transaksi_item->tanggal)->format('d/m/Y') : '-' }}
                    </td>
                    <td>{{ ucfirst($transaksi_item->jenis ?? '-') }}</td>
                    <td>{{ $transaksi_item->kategori ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($transaksi_item->nominal ?? 0, 0, ',', '.') }}</td>
                    <td class="text-left">{{ $transaksi_item->deskripsi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px;">
                        <em>Tidak ada data transaksi untuk periode ini.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-container">
        <table class="summary-table">
            <tr>
                <td class="summary-label">Total Pemasukan:</td>
                <td class="summary-value" style="color: green;">
                    Rp {{ number_format($transaksi->where('jenis', 'pemasukan')->sum('nominal'), 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td class="summary-label">Total Pengeluaran:</td>
                <td class="summary-value" style="color: red;">
                    Rp {{ number_format($transaksi->where('jenis', 'pengeluaran')->sum('nominal'), 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
