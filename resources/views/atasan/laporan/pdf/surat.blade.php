<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Arsip Surat</title>
    <style>
        {!! file_get_contents(resource_path('views/atasan/laporan/pdf/styles/base.css')) !!} {!! file_get_contents(resource_path('views/atasan/laporan/pdf/styles/surat.css')) !!}
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/btb.png') }}" alt="Logo" class="logo-left">
        <img src="{{ public_path('images/Logo BTC.png') }}" alt="Logo" class="logo-right">
        <div class="title">
            <h2>Laporan Arsip Surat {{ !empty($periodeLabel) ? $periodeLabel : 'Semua Periode' }}</h2>
            <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-no-surat">No. Surat</th>
                <th class="col-kategori">Kategori</th>
                <th class="col-tanggal">Tgl Surat</th>
                <th class="col-pengirim">Dari/Pengirim</th>
                <th class="col-penerima">Kepada/Penerima</th>
                <th class="col-perihal">Perihal</th>
                <th class="col-tanggal">Tgl Diterima</th>
                <th class="col-deskripsi">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($surat as $index => $surat_item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $surat_item->no_surat ?? '-' }}</td>
                    <td>{{ ucfirst($surat_item->kategori_surat ?? '-') }}</td>
                    <td>{{ $surat_item->tanggal_surat ? \Carbon\Carbon::parse($surat_item->tanggal_surat)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-left">
                        {{ $surat_item->kategori_surat == 'masuk' ? $surat_item->dari ?? ($surat_item->pengirim ?? '-') : $surat_item->pengirim ?? ($surat_item->dari ?? '-') }}
                    </td>
                    <td class="text-left">
                        {{ $surat_item->kategori_surat == 'masuk' ? $surat_item->kepada ?? ($surat_item->penerima ?? '-') : $surat_item->penerima ?? ($surat_item->kepada ?? '-') }}
                    </td>
                    <td class="text-left">{{ $surat_item->perihal ?? '-' }}</td>
                    <td>{{ $surat_item->tanggal_diterima ? \Carbon\Carbon::parse($surat_item->tanggal_diterima)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-left">{{ $surat_item->deskripsi_surat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px;">
                        <em>Tidak ada data surat untuk periode ini.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
