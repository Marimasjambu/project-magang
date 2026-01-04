<?php

namespace App\Http\Controllers\Admin;

use App\Models\Instruktur;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class InstrukturController extends Controller
{
    public function index()
    {
        $instrukturs = Instruktur::with('kursus')->latest()->get();
        return view('admin.instruktur.index', compact('instrukturs'));
    }

    public function create()
    {
        $kursusOptions = \App\Models\Kursus::all();
        return view('admin.instruktur.create', compact('kursusOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'email' => 'required|email|unique:users,email|unique:instrukturs,email',
            'password' => 'required|string|confirmed|min:6',
            'no_hp' => 'required|string|max:255',
            'keahlian' => 'required|array|min:1',
            'keahlian.*' => 'exists:kursus,id_kursus',
            'status' => 'required|in:aktif,cuti,berhenti',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'instruktur',
                'profile_photo' => null,
            ]);

            //$user->sendEmailVerificationNotification();

            $instruktur = Instruktur::create([
                'user_id' => $user->id,
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'email' => $request->email,
                'no_hp' => $request->no_hp,
                'status' => $request->status,
                'foto' => null,
            ]);

            $instruktur->kursus()->sync($request->keahlian);

            DB::commit();

            return redirect()
                ->route('admin.instruktur.index')
                ->with('success', 'Instruktur berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function show(Instruktur $instruktur)
    {
        $instruktur->load(['kursus', 'siswa.pendaftaran', 'user']);
        return view('admin.instruktur.show', compact('instruktur'));
    }

    public function edit(Instruktur $instruktur)
    {
        $kursusOptions = \App\Models\Kursus::all();
        $selectedKeahlian = $instruktur->kursus->pluck('id_kursus')->toArray();
        return view('admin.instruktur.edit', compact('instruktur', 'kursusOptions', 'selectedKeahlian'));
    }

    public function update(Request $request, Instruktur $instruktur)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'required|string|max:255',
            'keahlian' => 'required|array|min:1',
            'keahlian.*' => 'exists:kursus,id_kursus',
            'status' => 'required|in:aktif,cuti,berhenti',
        ]);

        DB::beginTransaction();
        try {
            $data = [
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_hp' => $request->no_hp,
                'status' => $request->status,
            ];

            $instruktur->update($data);
            $instruktur->kursus()->sync($request->keahlian ?? []);

            if ($instruktur->user) {
                $instruktur->user->update(['name' => $request->nama]);
            }

            DB::commit();

            return redirect()
                ->route('admin.instruktur.show', $instruktur->id)
                ->with('success', 'Data instruktur berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy(Instruktur $instruktur)
    {
        DB::beginTransaction();
        try {
            if ($instruktur->foto && file_exists(public_path('uploads/instruktur/' . $instruktur->foto))) {
                unlink(public_path('uploads/instruktur/' . $instruktur->foto));
            }

            $instruktur->kursus()->detach();

            if ($instruktur->user) {
                $instruktur->user->delete();
            }

            $instruktur->delete();

            DB::commit();

            return redirect()
                ->route('admin.instruktur.index')
                ->with('success', 'Instruktur dan akun user berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menghapus: ' . $e->getMessage()]);
        }
    }
}