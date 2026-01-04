<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\ArsipSurat;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonthYear = $request->get('month', '');
        $perPage = 10;

        try {
            if ($selectedMonthYear && preg_match('/^\d{4}-\d{2}$/', $selectedMonthYear)) {
                [$year, $mon] = explode('-', $selectedMonthYear);

                $inventaris = Barang::whereYear('tanggal_beli', $year)
                    ->whereMonth('tanggal_beli', $mon)
                    ->latest()
                    ->paginate($perPage, ['*'], 'inventaris_page');

                $transaksi = Transaksi::whereYear('tanggal', $year)
                    ->whereMonth('tanggal', $mon)
                    ->latest()
                    ->paginate($perPage, ['*'], 'transaksi_page');

                $surat = ArsipSurat::whereYear('tanggal_surat', $year)
                    ->whereMonth('tanggal_surat', $mon)
                    ->latest()
                    ->paginate($perPage, ['*'], 'surat_page');
            } else {
                $inventaris = Barang::latest()->paginate($perPage, ['*'], 'inventaris_page');
                $transaksi = Transaksi::latest()->paginate($perPage, ['*'], 'transaksi_page');
                $surat = ArsipSurat::latest()->paginate($perPage, ['*'], 'surat_page');
            }

            return view('atasan.laporan.index', compact('inventaris', 'transaksi', 'surat', 'selectedMonthYear'));
        } catch (\Exception $e) {
            return view('atasan.laporan.index', [
                'inventaris' => collect()->paginate($perPage),
                'transaksi' => collect()->paginate($perPage),
                'surat' => collect()->paginate($perPage),
                'selectedMonthYear' => $selectedMonthYear
            ]);
        }
    }

    public function downloadPdf(Request $request)
    {
        $selectedMonthYear = $request->get('month', '');
        $type = $request->get('type', 'inventaris');

        $data = $this->getFilteredData($selectedMonthYear, $type);

        $viewMap = [
            'inventaris' => 'atasan.laporan.pdf.inventaris',
            'transaksi' => 'atasan.laporan.pdf.transaksi',
            'surat' => 'atasan.laporan.pdf.surat'
        ];

        $filenameMap = [
            'inventaris' => 'Laporan Inventaris',
            'transaksi' => 'Laporan Transaksi',
            'surat' => 'Laporan Arsip Surat'
        ];

        $view = $viewMap[$type] ?? $viewMap['inventaris'];
        $filename = $filenameMap[$type] ?? $filenameMap['inventaris'];

        $pdf = PDF::loadView($view, $data);
        return $pdf->download($filename . '.pdf');
    }

    private function getFilteredData($selectedMonthYear, $type)
    {
        $data = [];

        $inventarisQuery = Barang::query();
        $transaksiQuery = Transaksi::query();
        $suratQuery = ArsipSurat::query();

        if ($selectedMonthYear && preg_match('/^\d{4}-\d{2}$/', $selectedMonthYear)) {
            [$year, $mon] = explode('-', $selectedMonthYear);

            $inventarisQuery->whereYear('tanggal_beli', $year)->whereMonth('tanggal_beli', $mon);
            $transaksiQuery->whereYear('tanggal', $year)->whereMonth('tanggal', $mon);
            $suratQuery->whereYear('tanggal_surat', $year)->whereMonth('tanggal_surat', $mon);

            $months = [
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            ];
            
            $data['periodeLabel'] = ($months[$mon] ?? '') . ' ' . $year;
        } else {
            $data['periodeLabel'] = 'Semua Periode';
        }

        if ($type === 'inventaris') {
            $data['inventaris'] = $inventarisQuery->latest()->get();
        } elseif ($type === 'transaksi') {
            $data['transaksi'] = $transaksiQuery->latest()->get();
        } elseif ($type === 'surat') {
            $data['surat'] = $suratQuery->latest()->get();
        }

        return $data;
    }
}
