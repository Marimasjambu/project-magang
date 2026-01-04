<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $req)
    {
        
        $bulan = $req->integer('bulan');     
        $tahun = $req->integer('tahun');     
        $month = $req->get('month');

        $pemasukan = Transaksi::where('jenis', 'pemasukan');
        $pengeluaran = Transaksi::where('jenis', 'pengeluaran');

        if ($tahun && $bulan) {
            $pemasukan->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan);
            $pengeluaran->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan);
        } elseif ($month && preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$y, $m] = explode('-', $month);
            $pemasukan->whereYear('tanggal', (int)$y)->whereMonth('tanggal', (int)$m);
            $pengeluaran->whereYear('tanggal', (int)$y)->whereMonth('tanggal', (int)$m);
        }

        $pemasukan = $pemasukan->orderByDesc('tanggal')->paginate(10)->withQueryString();
        $pengeluaran = $pengeluaran->orderByDesc('tanggal')->paginate(10)->withQueryString();

        $chartLabels = []; $chartPemasukan = []; $chartPengeluaran = [];

        return view('admin.transaksi.index', compact(
            'pemasukan', 'pengeluaran', 'chartLabels', 'chartPemasukan', 'chartPengeluaran'
        ));
    }

    public function create($jenis)
    {
        if (!in_array($jenis, ['pemasukan', 'pengeluaran'])) {
            abort(404);
        }

        $kategoriPengeluaran = ['sewa', 'operasional', 'utility', 'Lainnya'];
        return view('admin.transaksi.create', compact('jenis', 'kategoriPengeluaran'));
    }


    public function store(Request $request)
    {
        $rules = [
            'jenis'     => ['required', 'in:pemasukan,pengeluaran'],
            'tanggal'   => ['required', 'date'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'nominal'   => ['required', 'numeric', 'min:0'],
        ];

        if ($request->jenis === 'pengeluaran') {
            $rules['kategori'] = ['required', 'string', 'max:100'];
        }

        $data = $request->validate($rules);

        Transaksi::create($data);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $kategoriPengeluaran = ['sewa', 'operasional', 'utility', 'Lainnya'];
        return view('admin.transaksi.edit', compact('transaksi', 'kategoriPengeluaran'));
    }

    public function show(Transaksi $transaksi)
    {
        //
    }

    public function update(Request $request, Transaksi $transaksi, $id)
    {
        $request->validate([
            'jenis'     => ['required', 'in:pemasukan,pengeluaran'],
            'tanggal'   => ['required', 'date'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'nominal'   => ['required', 'numeric', 'min:0'],
            'kategori'  => $request->jenis === 'pengeluaran' ? ['required', 'string', 'max:100'] : ['nullable'],
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update($request->all());

        return redirect()->route('admin.transaksi.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Transaksi $transaksi, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
