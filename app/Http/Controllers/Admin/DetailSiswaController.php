<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\DetailSiswa;
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Instruktur;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DetailSiswaController extends Controller
{

    public function index(Request $request)
    {
        $query = DetailSiswa::with([
            'pendaftaran',
            'instruktur',
        ]);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter pencarian (nama, NIS, no HP)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nis', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('pendaftaran', function ($q2) use ($searchTerm) {
                      $q2->where('nama', 'like', '%' . $searchTerm . '%')
                         ->orWhere('no_hp', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        $siswa = $query->latest()->paginate(10)->withQueryString();
        $totalSiswa = DetailSiswa::count();
        $siswaAktif = DetailSiswa::where('status', 'aktif')->count();
        $siswaLulus = DetailSiswa::where('status', 'lulus')->count();
        $siswaAlumni = DetailSiswa::where('status', 'alumni')->count();

        return view('admin.siswa.index', compact(
            'siswa',
            'totalSiswa',
            'siswaAktif',
            'siswaLulus',
            'siswaAlumni'
        ));
    }


    public function create()
    {
        $pendaftaran = Pendaftaran::orderBy('nama')->get();
        $instrukturs = Instruktur::orderBy('nama')->get();
        $usedPendaftaranIds = DetailSiswa::pluck('pendaftaran_id')->toArray();
        
        return view('admin.siswa.create', compact('pendaftaran', 'instrukturs', 'usedPendaftaranIds'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id|unique:detail_siswa,pendaftaran_id',
            'nama_ortu' => 'nullable|string|max:255',
            'ijasah' => 'nullable|string|in:SMA,SMK,MA,S1,S2,S3,D3,D4',
            'status' => 'required|in:aktif,lulus,alumni,berhenti',
            'instruktur_id' => 'nullable|exists:instrukturs,id',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($request->pendaftaran_id);

        DB::beginTransaction();
        try {
            $nis = $this->generateUniqueNis();
            $plainPassword = Str::random(12);
            $hashedPassword = Hash::make($plainPassword);

            $user = User::create([
                'name' => $pendaftaran->nama,
                'email' => $pendaftaran->email,
                'password' => $hashedPassword,
                'role' => 'siswa',
                'email_verified_at' => now(),
            ]);

            DetailSiswa::create([
                'pendaftaran_id' => $pendaftaran->id,
                'nis' => $nis,
                'nama_ortu' => $request->nama_ortu ?? '',
                'ijasah' => $request->ijasah,
                'status' => $request->status,
                'user_id' => $user->id,
                'instruktur_id' => $request->instruktur_id,
            ]);

            DB::commit();

            return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['general' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }


    public function show(string $id)
    {
        
        $siswa = DetailSiswa::with([
            'pendaftaran.kursus',
            'pendaftaran.paket.sistemBelajar',
            'instruktur',
            'user'
        ])->findOrFail($id);
        
        return view('admin.siswa.show', compact('siswa'));
    }


    public function edit(string $id)
    {
        $siswa = DetailSiswa::with(['pendaftaran', 'instruktur'])->findOrFail($id);
        $instrukturs = Instruktur::orderBy('nama')->get();
        
        return view('admin.siswa.edit', compact('siswa', 'instrukturs'));
    }


    public function update(Request $request, string $id)
    {
        $siswa = DetailSiswa::findOrFail($id);

        $request->validate([
            'nama_ortu' => 'nullable|string|max:255',
            'ijasah' => 'nullable|string|in:SMA,SMK,MA,S1,S2,S3,D3,D4',
            'status' => 'required|in:aktif,lulus,alumni,berhenti',
            'instruktur_id' => 'nullable|exists:instrukturs,id',
        ]);

        try {
            $siswa->update([
                'nama_ortu' => $request->nama_ortu,
                'ijasah' => $request->ijasah,
                'status' => $request->status,
                'instruktur_id' => $request->instruktur_id,
            ]);

            return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        $siswa = DetailSiswa::findOrFail($id);

        DB::beginTransaction();
        try {
            
            if ($siswa->user) {
                $siswa->user->delete();
            }

            $siswa->delete();
            
            DB::commit();

            return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['general' => 'Gagal menghapus data: ' . $e->getMessage()]);
        }
    }

    private function generateUniqueNis(): string
    {
        $year = now()->format('Y');
        for ($i = 0; $i < 5; $i++) {
            $nis = $year . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            if (!DetailSiswa::where('nis', $nis)->exists()) {
                return $nis;
            }
        }
        return $year . substr((string) (int) microtime(true), -6);
    }
}
