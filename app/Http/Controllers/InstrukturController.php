<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\Instruktur;
use App\Models\Kursus;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class InstrukturController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        try {
            $instruktur = Instruktur::where('user_id', $userId)->first();
        } catch (\Exception $e) {
            $instruktur = null;
        }

        if (!$instruktur) {
            return view('instruktur.index', [
                'jumlahSiswa' => 0,
                'jadwalMingguIni' => 0,
                'totalNilai' => 0,
                'jadwalList' => []
            ]);
        }

        $instrukturId = $instruktur->getKey();

        try {
            $jumlahSiswa = DB::table('detail_siswa')
                ->where('instruktur_id', $instrukturId)
                ->distinct('pendaftaran_id')
                ->count('pendaftaran_id');
        } catch (\Exception $e) {
            $jumlahSiswa = 0;
        }

        try {
            $jadwalMingguIni = DB::table('sesi_les as s')
                ->join('detail_siswa as ds', 'ds.pendaftaran_id', '=', 's.pendaftaran_id')
                ->where('ds.instruktur_id', $instrukturId)
                ->whereBetween('s.tanggal', [now()->startOfWeek(), now()->endOfWeek()])
                ->count();
        } catch (\Exception $e) {
            $jadwalMingguIni = 0;
        }

        try {
            $totalNilai = DB::table('detail_siswa')
                ->where('instruktur_id', $instrukturId)
                ->whereNotNull('nilai_sikap')
                ->whereNotNull('nilai_tugas')
                ->whereNotNull('nilai_teori')
                ->whereNotNull('nilai_praktik')
                ->count();
        } catch (\Exception $e) {
            $totalNilai = 0;
        }

        try {
            $jadwalList = DB::table('sesi_les as s')
                ->join('detail_siswa as ds', 'ds.pendaftaran_id', '=', 's.pendaftaran_id')
                ->join('pendaftaran as p', 'p.id', '=', 's.pendaftaran_id')
                ->where('ds.instruktur_id', $instrukturId)
                ->whereDate('s.tanggal', now()->toDateString())
                ->select('s.*', 'p.nama as nama_siswa')
                ->orderBy('s.jam_mulai')
                ->get();
        } catch (\Exception $e) {
            $jadwalList = [];
        }


        return view('instruktur.index', compact(
            'jumlahSiswa',
            'jadwalMingguIni',
            'totalNilai',
            'jadwalList'
        ));
    }

    public function profile()
    {
        $userId = Auth::id();

        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->with('error', 'User tidak ditemukan.');
        }

        $instruktur = Instruktur::where('user_id', $userId)->first();

        return view('instruktur.profile', compact('user', 'instruktur'));
    }

    public function updateProfile(Request $request)
    {
        $userId = Auth::id();

        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($request->has('delete_photo')) {
            $user = User::find($userId);
            if ($user && $user->profile_photo) {
                $photoPath = public_path('uploads/instruktur/' . $user->profile_photo);
                if (file_exists($photoPath)) {
                    unlink($photoPath);
                }
                $user->profile_photo = null;
                $user->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil dihapus',
                'profile_photo' => asset('assets/images/undraw_profile_2.svg')
            ]);
        }

        $user = User::find($userId);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'password' => 'nullable|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        $validated = $request->validate($rules);

        $emailChanged = false;
        $oldEmail = $user->email;

        if ($validated['email'] !== $oldEmail) {
            $emailChanged = true;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && file_exists(public_path('uploads/instruktur/' . $user->profile_photo))) {
                unlink(public_path('uploads/instruktur/' . $user->profile_photo));
            }

            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/instruktur'), $filename);

            $user->profile_photo = $filename;
        }

        $instruktur = Instruktur::where('user_id', $userId)->first();
        if ($instruktur) {
            $instruktur->nama = $validated['name'];
            $instruktur->save();
        }

        if ($emailChanged) {
            $user->email_verified_at = null;
            $user->save();

            $user->sendEmailVerificationNotification();

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'success' => true,
                'email_changed' => true,
                'message' => 'Email berhasil diubah. Link verifikasi telah dikirim ke email baru Anda.',
                'redirect' => route('login')
            ]);
        }

        $user->save();

        $profilePhotoUrl = $user->profile_photo
            ? asset('uploads/instruktur/' . $user->profile_photo)
            : asset('assets/images/undraw_profile_2.svg');

        return response()->json([
            'success' => true,
            'email_changed' => false,
            'message' => 'Profile berhasil diperbarui',
            'profile_photo' => $profilePhotoUrl,
        ]);
    }
}
