<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Instruktur;
use App\Models\DetailSiswa;
use App\Models\Pendaftaran;


class InstrukturJadwalController extends Controller
{
    public function create()
    {

        $instrukturs = Instruktur::select('id', 'nama')->orderBy('nama')->get();

        $siswaList = DetailSiswa::query()
            ->whereNull('instruktur_id')
            ->join('pendaftaran', 'pendaftaran.id', '=', 'detail_siswa.pendaftaran_id')
            ->select('detail_siswa.pendaftaran_id', 'pendaftaran.nama', 'pendaftaran.email')
            ->orderBy('pendaftaran.nama')
            ->get();

        return view('admin.jadwal.instruktur.create', compact('instrukturs', 'siswaList'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'instruktur_id'  => 'required|exists:instrukturs,id',
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
        ]);

        $detail = DetailSiswa::where('pendaftaran_id', $data['pendaftaran_id'])->firstOrFail();

        if (!is_null($detail->instruktur_id)) {
            return back()->withErrors(['pendaftaran_id' => 'Siswa ini sudah punya instruktur.']);
        }

        $detail->update(['instruktur_id' => $data['instruktur_id']]);

        return redirect()->route('admin.jadwal.instruktur')
            ->with('success', 'Penugasan instruktur tersimpan.');
    }
}
