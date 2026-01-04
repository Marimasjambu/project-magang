<?php

namespace App\Http\Controllers\Atasan;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TransaksiController extends Controller
{

    public function index()
    {
        $transaksi = Transaksi::latest()->paginate(10);
        $pemasukan = Transaksi::where('jenis', 'pemasukan')->latest()->get();
        $pengeluaran = Transaksi::where('jenis', 'pengeluaran')->latest()->get();

        $months = collect(range(0, 5))->map(function ($i) {
            return now()->subMonths($i)->format('Y-m');
        })->reverse();

        $chartLabels = $months->map(fn($m) => \Carbon\Carbon::createFromFormat('Y-m', $m)->format('M Y'));
        $chartPemasukan = $months->map(function ($m) {
            return Transaksi::where('jenis', 'pemasukan')
                ->where('tanggal', 'like', "$m%")
                ->sum('nominal');
        });
        $chartPengeluaran = $months->map(function ($m) {
            return Transaksi::where('jenis', 'pengeluaran')
                ->where('tanggal', 'like', "$m%")
                ->sum('nominal');
        });

        
        $totalPemasukan = $pemasukan->sum('nominal');
        $totalPengeluaran = $pengeluaran->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('atasan.transaksi.index', compact(
            'transaksi',
            'pemasukan',
            'pengeluaran',
            'chartLabels',
            'chartPemasukan',
            'chartPengeluaran',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));
    }


    public function create()
    {
        return redirect()->route('atasan.transaksi.index')->with('error', 'Atasan tidak dapat menambah transaksi. Silakan hubungi Admin.');
    }


    public function store(Request $request)
    {
        return redirect()->route('atasan.transaksi.index')->with('error', 'Atasan tidak dapat menambah transaksi. Silakan hubungi Admin.');
    }


    public function show(Transaksi $transaksi)
    {
        return view('atasan.transaksi.show', compact('transaksi'));
    }


    public function edit(Transaksi $transaksi)
    {
        return redirect()->route('atasan.transaksi.index')->with('error', 'Atasan tidak dapat mengedit transaksi. Silakan hubungi Admin.');
    }


    public function update(Request $request, Transaksi $transaksi)
    {
        return redirect()->route('atasan.transaksi.index')->with('error', 'Atasan tidak dapat mengedit transaksi. Silakan hubungi Admin.');
    }


    public function destroy(Transaksi $transaksi)
    {
        return redirect()->route('atasan.transaksi.index')->with('error', 'Atasan tidak dapat menghapus transaksi. Silakan hubungi Admin.');
    }
}
