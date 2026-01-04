<?php

namespace App\Http\Controllers;

use App\Models\ArsipSurat;
use App\Models\Barang;
use App\Models\DetailSiswa;
use App\Models\Instruktur;
use App\Models\Pendaftaran;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class AtasanController extends Controller
{
    public function index()
    {
        try {
            
            $jumlahAdmin = 0;
            $jumlahInventaris = 0;
            $jumlahTransaksi = 0;
            $jumlahArsipSurat = 0;

            try {
                $jumlahAdmin = User::where('role', 'admin')->count();
            } catch (\Exception $e) {
                
            }

            try {
                $jumlahInventaris = Barang::count();
            } catch (\Exception $e) {
                
            }

            try {
                $jumlahTransaksi = Transaksi::count();
            } catch (\Exception $e) {
                
            }

            try {
                $jumlahArsipSurat = ArsipSurat::count();
            } catch (\Exception $e) {
                
            }

            
            $transactionLabels = [];
            $transactionValues = [];
            $inventoryLabels = [];
            $inventoryValues = [];
            $recentActivities = [];

            
            try {
                
                $pemasukanData = Transaksi::selectRaw('MONTH(tanggal) as month, YEAR(tanggal) as year, SUM(nominal) as total')
                    ->where('jenis', 'pemasukan')
                    ->where('tanggal', '>=', Carbon::now()->subMonths(6))
                    ->groupBy('year', 'month')
                    ->orderBy('year', 'asc')
                    ->orderBy('month', 'asc')
                    ->get();

                
                $pengeluaranData = Transaksi::selectRaw('MONTH(tanggal) as month, YEAR(tanggal) as year, SUM(nominal) as total')
                    ->where('jenis', 'pengeluaran')
                    ->where('tanggal', '>=', Carbon::now()->subMonths(6))
                    ->groupBy('year', 'month')
                    ->orderBy('year', 'asc')
                    ->orderBy('month', 'asc')
                    ->get();

                
                $transactionLabels = [];
                $pemasukanValues = [];
                $pengeluaranValues = [];

                for ($i = 5; $i >= 0; $i--) {
                    $date = Carbon::now()->subMonths($i);
                    $month = $date->month;
                    $year = $date->year;
                    $label = $date->format('M Y');

                    $transactionLabels[] = $label;

                    $pemasukan = $pemasukanData->first(function ($item) use ($month, $year) {
                        return $item->month == $month && $item->year == $year;
                    });
                    $pemasukanValues[] = $pemasukan ? (int)$pemasukan->total : 0;

                    $pengeluaran = $pengeluaranData->first(function ($item) use ($month, $year) {
                        return $item->month == $month && $item->year == $year;
                    });
                    $pengeluaranValues[] = $pengeluaran ? (int)$pengeluaran->total : 0;
                }
            } catch (\Exception $e) {
                
                $transactionLabels = [];
                $pemasukanValues = [];
                $pengeluaranValues = [];
            }

            
            try {
                $inventoryData = Barang::selectRaw('kondisi, COUNT(*) as count, GROUP_CONCAT(nama_barang SEPARATOR ", ") as nama_barang')
                    ->groupBy('kondisi')
                    ->get();

                $inventoryLabels = $inventoryData->map(function ($item) {
                    $label = $item->kondisi;
                    if ($item->nama_barang) {
                        $label .= ' (' . $item->nama_barang . ')';
                    }
                    return $label;
                })->filter()->values()->toArray();
                $inventoryValues = $inventoryData->pluck('count')->filter()->values()->toArray();
            } catch (\Exception $e) {
                
            }

            try {
                $recentActivities = User::where('role', 'admin')
                    ->latest()
                    ->take(5)
                    ->get(['name', 'email', 'created_at'])
                    ->toArray();
            } catch (\Exception $e) {
                
            }

            return view('atasan.index', compact(
                'jumlahAdmin',
                'jumlahInventaris',
                'jumlahTransaksi',
                'jumlahArsipSurat',
                'transactionLabels',
                'pemasukanValues',
                'pengeluaranValues',
                'inventoryLabels',
                'inventoryValues',
                'recentActivities'
            ));
        } catch (\Exception $e) {
            return view('atasan.index', [
                'jumlahAdmin' => 0,
                'jumlahInventaris' => 0,
                'jumlahTransaksi' => 0,
                'jumlahArsipSurat' => 0,
                'transactionLabels' => [],
                'transactionValues' => [],
                'inventoryLabels' => [],
                'inventoryValues' => [],
                'recentActivities' => []
            ]);
        }
    }

    public function monitoring()
    {
        
        $siswa = DetailSiswa::with([
            'user',
            'pendaftaran.user',
            'pendaftaran.paket.kursus',
            'pendaftaran.paket.sistemBelajar',
            'instruktur'
        ])->paginate(10, ['*'], 'siswa_page'); 

        $instruktur = Instruktur::with('kursus')
            ->paginate(10, ['*'], 'instruktur_page');

        return view('atasan.monitoring.index', compact('siswa', 'instruktur'));
    }

    public function profile()
    {
        return view('atasan.profile');
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'User not authenticated.'], 401);
            }
            return redirect()->route('admin.profile')->with('error', 'User not authenticated.');
        }

        if ($request->has('delete_photo') && $request->delete_photo == 'true') {
            if ($user->profile_photo && file_exists(public_path('uploads/profile_photos/' . $user->profile_photo))) {
                @unlink(public_path('uploads/profile_photos/' . $user->profile_photo));
            }
            $user->profile_photo = null;
            $user->save();

            if ($request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil dihapus.',
                    'profile_photo' => asset('assets/images/undraw_profile_2.svg')
                ]);
            }

            return redirect()->route('admin.profile')->with('success', 'Foto profil berhasil dihapus.');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        $validated = $request->validate($rules);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && file_exists(public_path('uploads/profile_photos/' . $user->profile_photo))) {
                @unlink(public_path('uploads/profile_photos/' . $user->profile_photo));
            }
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profile_photos'), $filename);
            $user->profile_photo = $filename;
        }

        $changingEmail = isset($validated['email']) && $validated['email'] !== $user->email;
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($changingEmail) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($changingEmail && method_exists($user, 'sendEmailVerificationNotification')) {
            $user->sendEmailVerificationNotification();
        }

        $msg = 'Profil berhasil diperbarui.' . ($changingEmail ? ' Silakan verifikasi email baru.' : '');

        if ($changingEmail) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'logout' => true,
                    'redirect' => route('login')
                ], 200);
            }

            return redirect()->route('login')->with('success', $msg);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $msg], 200);
        }

        return redirect()->route('admin.profile')->with('success', $msg);
    }
}
