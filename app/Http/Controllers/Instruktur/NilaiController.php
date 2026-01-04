<?php

namespace App\Http\Controllers\Instruktur;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Instruktur;
use App\Models\DetailSiswa;

class NilaiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $instruktur = Instruktur::where('user_id', $userId)->first();

        if (!$instruktur) {
            return view('instruktur.nilai.index', ['siswa' => collect()]);
        }

        $siswa = $instruktur->siswa()
            ->with(['pendaftaran.kursus', 'pendaftaran.paket', 'user'])
            ->get();

        return view('instruktur.nilai.index', compact('siswa'));
    }


    public function edit($id)
    {
        $userId = Auth::id();
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $instruktur = Instruktur::where('user_id', $userId)->first();
        if (!$instruktur) {
            return redirect()->route('instruktur.nilai.index')->with('error', 'Instruktur tidak ditemukan.');
        }

        $siswa = $instruktur->siswa()
            ->where('id_siswa', $id)
            ->with(['pendaftaran.paket.kursus', 'user'])
            ->first();

        if (!$siswa) {
            return redirect()->route('instruktur.nilai.index')->with('error', 'Siswa tidak ditemukan.');
        }

        return view('instruktur.nilai.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai_sikap'   => 'required|numeric|min:0|max:100',
            'nilai_tugas'   => 'required|numeric|min:0|max:100',
            'nilai_teori'   => 'required|numeric|min:0|max:100',
            'nilai_praktik' => 'required|numeric|min:0|max:100',
        ]);

        $userId = Auth::id();
        $instruktur = Instruktur::where('user_id', $userId)->first();

        if (!$instruktur || !$instruktur->siswa()->where('id_siswa', $id)->exists()) {
            return redirect()->route('instruktur.nilai.index')->with('error', 'Akses ditolak.');
        }

        $detailSiswa = DetailSiswa::where('id_siswa', $id)
            ->where('instruktur_id', $instruktur->getKey())
            ->firstOrFail();

        $detailSiswa->update([
            'nilai_sikap'   => $request->nilai_sikap,
            'nilai_tugas'   => $request->nilai_tugas,
            'nilai_teori'   => $request->nilai_teori,
            'nilai_praktik' => $request->nilai_praktik,
        ]);

        return redirect()->route('instruktur.nilai.index')->with('success', 'Nilai berhasil diperbarui.');
    }
}
