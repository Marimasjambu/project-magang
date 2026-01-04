<?php

namespace App\Http\Controllers\Admin;

use App\Models\ArsipSurat;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ArsipSuratController extends Controller
{
    public function index(Request $req)
    {
        $bulan = $req->integer('bulan');
        $tahun = $req->integer('tahun');
        $month = $req->get('month');

        $masuk = ArsipSurat::where('kategori_surat', 'masuk');
        $keluar = ArsipSurat::where('kategori_surat', 'keluar');

        if ($tahun && $bulan) {
            $masuk->whereYear('tanggal_surat', $tahun)->whereMonth('tanggal_surat', $bulan);
            $keluar->whereYear('tanggal_surat', $tahun)->whereMonth('tanggal_surat', $bulan);
        } elseif ($month && preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$y, $m] = explode('-', $month);
            $masuk->whereYear('tanggal_surat', (int)$y)->whereMonth('tanggal_surat', (int)$m);
            $keluar->whereYear('tanggal_surat', (int)$y)->whereMonth('tanggal_surat', (int)$m);
        }

        $suratMasuk  = $masuk->orderByDesc('tanggal_surat')->paginate(10)->withQueryString();
        $suratKeluar = $keluar->orderByDesc('tanggal_surat')->paginate(10)->withQueryString();

        return view('admin.arsip.index', compact('suratMasuk', 'suratKeluar'));
    }

    public function create(string $kategori)
    {
        return view('admin.arsip.create', compact('kategori'));
    }

    public function store(Request $request, string $kategori)
    {
        $rules = [
            'no_surat' => ['required', 'string', 'max:100'],
            'kategori_surat' => ['required', Rule::in(['masuk', 'keluar'])],
            'tanggal_surat' => ['required', 'date'],
            'perihal' => ['required', 'string', 'max:255'],
            'deskripsi_surat' => ['nullable', 'string'],
            'file_surat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
        if ($kategori === 'masuk') {
            $rules += [
                'pengirim' => ['required', 'string', 'max:255'],
                'penerima' => ['nullable', 'string', 'max:255'],
                'tanggal_diterima' => ['required', 'date'],
            ];
        } else {
            $rules += [
                'dari' => ['required', 'string', 'max:255'],
                'kepada' => ['required', 'string', 'max:255'],
            ];
        }

        $data = $request->validate($rules);
        if ($request->hasFile('file_surat')) {
            $data['file_surat'] = $request->file('file_surat')->store('arsip', 'public');
        }
        ArsipSurat::create($data);

        return redirect()->route('admin.arsip.index')->with('success', 'Surat berhasil diarsipkan.');
    }

    public function show(ArsipSurat $arsipSurat)
    {
        return view('admin.arsip.show', compact('arsipSurat'));
    }

    public function edit(ArsipSurat $arsipSurat)
    {
        return view('admin.arsip.edit', compact('arsipSurat'));
    }

    public function update(Request $request, ArsipSurat $arsipSurat)
    {
        $rules = [
            'no_surat'       => ['required', 'string', 'max:100'],
            'kategori_surat' => ['required', Rule::in(['masuk', 'keluar'])],
            'tanggal_surat'  => ['required', 'date'],
            'perihal'        => ['required', 'string', 'max:255'],
            'deskripsi_surat' => ['nullable', 'string'],
            'file_surat'     => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'pengirim'         => ['nullable', 'string', 'max:255'],
            'penerima'         => ['nullable', 'string', 'max:255'],
            'tanggal_diterima' => ['nullable', 'date'],
            'dari'             => ['nullable', 'string', 'max:255'],
            'kepada'           => ['nullable', 'string', 'max:255'],
        ];
        $data = $request->validate($rules);

        if ($request->hasFile('file_surat')) {
            if ($arsipSurat->file_surat) Storage::disk('public')->delete($arsipSurat->file_surat);
            $data['file_surat'] = $request->file('file_surat')->store('arsip', 'public');
        } elseif ($request->boolean('hapus_file')) {
            if ($arsipSurat->file_surat) Storage::disk('public')->delete($arsipSurat->file_surat);
            $data['file_surat'] = null;
        }

        $arsipSurat->update($data);

        return redirect()->route('admin.arsip.show', $arsipSurat->id)->with('success', 'Data surat berhasil diperbarui.');
    }

    public function destroy(ArsipSurat $arsipSurat)
    {
        if ($arsipSurat->file_surat) Storage::disk('public')->delete($arsipSurat->file_surat);
        $arsipSurat->delete();

        return redirect()->route('admin.arsip.index')->with('success', 'Data surat berhasil dihapus.');
    }
}
