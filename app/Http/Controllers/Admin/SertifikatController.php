<?php

namespace App\Http\Controllers\Admin;

use App\Models\Sertifikat;
use App\Models\DetailSiswa;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as RoutingController;

class SertifikatController extends RoutingController
{
    public function index()
    {
        $query = Sertifikat::with(['siswa.pendaftaran.kursus', 'siswa.pendaftaran.paket', 'siswa.user']);

        if (request('status')) {
            $query->where('status', request('status'));
        }

        
        if (request('q')) {
            $search = request('q');
            $query->whereHas('siswa', function($q) use ($search) {
                $q->where('nis', 'like', "%$search%")
                  ->orWhereHas('pendaftaran', function($qq) use ($search) {
                      $qq->where('nama', 'like', "%$search%");
                  });
            });
        }

        $sertifikats = $query->latest()->paginate(10)->appends(request()->query());
        return view('admin.sertifikat.index', compact('sertifikats'));
    }

    public function create()
    {
        $siswas = DetailSiswa::with('pendaftaran.kursus', 'pendaftaran.paket')->get();
        $usedDetailSiswaIds = Sertifikat::pluck('detail_siswa_id')->toArray();
        return view('admin.sertifikat.create', compact('siswas', 'usedDetailSiswaIds'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'detail_siswa_id' => 'required|exists:detail_siswa,id_siswa|unique:sertifikats,detail_siswa_id',
            'no_sertif' => 'nullable|string|unique:sertifikats',
            'status' => 'required|in:diproses,selesai,dihubungi,sudah diambil',
        ]);

        Sertifikat::create($request->all());

        return redirect()->route('admin.sertifikat.index')->with('success', 'Sertifikat berhasil dibuat');
    }

    public function show($id)
    {
        $sertifikat = Sertifikat::with(['siswa.pendaftaran.kursus', 'siswa.pendaftaran.paket', 'siswa.user'])->findOrFail($id);
        return view('admin.sertifikat.show', compact('sertifikat'));
    }

    public function edit($id)
    {
        $sertifikat = Sertifikat::with(['siswa.pendaftaran.kursus', 'siswa.pendaftaran.paket', 'siswa.user'])->findOrFail($id);
        $siswas = DetailSiswa::with('pendaftaran.kursus', 'pendaftaran.paket')->get();
        return view('admin.sertifikat.edit', compact('sertifikat', 'siswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'detail_siswa_id' => 'required|exists:detail_siswa,id_siswa',
            'no_sertif' => 'nullable|string|unique:sertifikats,no_sertif,' . $id . ',id_sertifikat',
            'status' => 'required|in:diproses,selesai,dihubungi,sudah diambil',
        ]);

        $sertifikat = Sertifikat::findOrFail($id);
        $sertifikat->update($request->all());

        return redirect()->route('admin.sertifikat.index')->with('success', 'Sertifikat berhasil diperbarui');
    }

    public function destroy($id)
    {
        $sertifikat = Sertifikat::findOrFail($id);
        $sertifikat->delete();

        return redirect()->route('admin.sertifikat.index')->with('success', 'Sertifikat berhasil dihapus');
    }

    
    public function updateStatus(Request $request, $id)
    {
        $sertifikat = Sertifikat::findOrFail($id);
        $sertifikat->status = $request->status;
        $sertifikat->save();

        return redirect()->route('admin.sertifikat.index')->with('success', 'Status sertifikat berhasil diperbarui');
    }
}
