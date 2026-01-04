<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Models\ArsipSurat;
use Illuminate\Http\Request;

class ArsipSuratController extends Controller
{
    public function index()
    {
        $arsipSurat = ArsipSurat::latest()->paginate(10);
        $totalSurat = ArsipSurat::count();
        $suratMasuk = ArsipSurat::where('kategori_surat', 'masuk')->count();
        $suratKeluar = ArsipSurat::where('kategori_surat', 'keluar')->count();

        $kategoriData = ArsipSurat::selectRaw('kategori_surat, COUNT(*) as count')
            ->groupBy('kategori_surat')
            ->get();

        $chartLabels = $kategoriData->pluck('kategori_surat')->map(function($kategori) {
            return ucfirst($kategori);
        })->values()->toArray();
        $chartValues = $kategoriData->pluck('count')->values()->toArray();

        return view('atasan.laporan.surat', compact(
            'arsipSurat',
            'totalSurat',
            'suratMasuk',
            'suratKeluar',
            'chartLabels',
            'chartValues'
        ));
    }

    public function show(ArsipSurat $arsipSurat)
    {
        return view('atasan.laporan.surat-detail', compact('arsipSurat'));
    }

    public function create()
    {
        return redirect()->route('atasan.laporan.surat')->with('error', 'Atasan tidak dapat menambah surat. Silakan hubungi Admin.');
    }

    public function store(Request $request)
    {
        return redirect()->route('atasan.laporan.surat')->with('error', 'Atasan tidak dapat menambah surat. Silakan hubungi Admin.');
    }


    public function edit(ArsipSurat $arsipSurat)
    {
        return redirect()->route('atasan.laporan.surat')->with('error', 'Atasan tidak dapat mengedit surat. Silakan hubungi Admin.');
    }


    public function update(Request $request, ArsipSurat $arsipSurat)
    {
        return redirect()->route('atasan.laporan.surat')->with('error', 'Atasan tidak dapat mengedit surat. Silakan hubungi Admin.');
    }


    public function destroy(ArsipSurat $arsipSurat)
    {
        return redirect()->route('atasan.laporan.surat')->with('error', 'Atasan tidak dapat menghapus surat. Silakan hubungi Admin.');
    }
}
