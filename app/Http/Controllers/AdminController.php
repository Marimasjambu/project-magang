<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kursus;
use App\Models\Barang;
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Instruktur;
use App\Models\Transaksi;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        try {
            $jumlahKursus = Kursus::count();
        } catch (\Exception $e) {
            $jumlahKursus = 0;
        }

        try {
            $totalInventaris = Barang::count();
        } catch (\Exception $e) {
            $totalInventaris = 0;
        }

        try {
            $totalAdmin = User::where('role', 'admin')->count();
        } catch (\Exception $e) {
            $totalAdmin = 0;
        }

        try {
            $totalInstruktur = Instruktur::count();
        } catch (\Exception $e) {
            $totalInstruktur = 0;
        }

        $year = now()->year;


        try {
            $rows = DB::table('pendaftaran')
                ->selectRaw('MONTH(tanggal_mulai) as bulan, COUNT(*) as total')
                ->whereYear('tanggal_mulai', $year)
                ->groupBy('bulan')
                ->pluck('total', 'bulan');
        } catch (\Exception $e) {
            $rows = [];
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];


        $labels = [];
        $data   = [];
        for ($m = 1; $m <= now()->month; $m++) {
            $labels[] = $namaBulan[$m];
            $data[]   = (int)($rows[$m] ?? 0);
        }

        try {
            $keuRows = Transaksi::selectRaw('MONTH(tanggal) as bulan, jenis, SUM(nominal) as total')
                ->whereYear('tanggal', $year)
                ->groupBy('bulan', 'jenis')
                ->get();
        } catch (\Exception $e) {
            $keuRows = collect();
        }

        
        $mapIn = collect($keuRows)->where('jenis', 'pemasukan')->pluck('total', 'bulan');
        $mapOut = collect($keuRows)->where('jenis', 'pengeluaran')->pluck('total', 'bulan');

        
        $keuLabels = [];
        $keuIn = [];
        $keuOut = [];
        for ($m = 1; $m <= now()->month; $m++) {
            $keuLabels[] = $namaBulan[$m];
            $keuIn[] = (int)($mapIn[$m] ?? 0);
            $keuOut[] = (int)($mapOut[$m] ?? 0);
        }
        

        return view('admin.index', compact(
            'jumlahKursus',
            'totalInventaris',
            'totalAdmin',
            'totalInstruktur',
            'labels',
            'data',
            'keuLabels',      
            'keuIn',          
            'keuOut'          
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

        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            return $request->ajax() || $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Unauthorized'], 401)
                : redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = User::find($userId);
        if (!$user) {
            return $request->ajax() || $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404)
                : redirect()->route('login')->with('error', 'User tidak ditemukan.');
        }

        
        if ($request->has('delete_photo')) {
            if ($user->profile_photo) {
                $photoPath = public_path('uploads/profile_photos/' . $user->profile_photo);
                if (is_file($photoPath)) {
                    @unlink($photoPath);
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
            if ($user->profile_photo && is_file(public_path('uploads/profile_photos/' . $user->profile_photo))) {
                @unlink(public_path('uploads/profile_photos/' . $user->profile_photo));
            }
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $userId . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profile_photos'), $filename);
            $user->profile_photo = $filename;
        }

        
        if ($emailChanged) {
            $user->email_verified_at = null;
            $user->save();

            if (method_exists($user, 'sendEmailVerificationNotification')) {
                $user->sendEmailVerificationNotification();
            }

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

        return response()->json([
            'success' => true,
            'email_changed' => false,
            'message' => 'Profil berhasil diperbarui',
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
