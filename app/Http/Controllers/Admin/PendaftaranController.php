<?php

namespace App\Http\Controllers\Admin;

use App\Services\ScheduleGeneratorFlex; 
use App\Models\SesiLes;          
use Carbon\Carbon;     
use App\Models\Kursus;
use App\Models\PaketKursus;
use App\Models\DetailSiswa;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    public function index()
    {
        $paketKursus = DB::table('paket_kursus')
            ->join('kursus', 'paket_kursus.kursus_id', '=', 'kursus.id_kursus')
            ->join('sistem_belajar', 'paket_kursus.sistem_belajar_id', '=', 'sistem_belajar.id')
            ->select(
                'paket_kursus.*',
                'kursus.nama_kursus',
                'sistem_belajar.jenis as jenis_sistem_belajar'
            )
            ->get();
        return view('admin.pendaftaran.index', compact('paketKursus'));
    }

    public function pendaftarIndex(Request $request)
    {

        $query = Pendaftaran::with([
            'kursus:id_kursus,nama_kursus',
            'paket:id_pkt,jenis_paket'
        ]);


        if ($request->filled('kursus_id')) {
            $query->where('kursus_id', $request->kursus_id);
        }

        $pendaftarans = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();


        $kursusList = Kursus::select('id_kursus', 'nama_kursus')
            ->orderBy('nama_kursus')
            ->get();

        return view('admin.pendaftaran.show', compact('pendaftarans', 'kursusList'));
    }

    public function detail($kursus_id)
    {
        
        $kursus = Kursus::findOrFail($kursus_id);

        return view('admin.pendaftaran.detail', compact('kursus'));
    }

    public function formulir($kursus_id)
    {
        $paketKursusId = request()->get('paket_kursus_id');
        $kursus = Kursus::findOrFail($kursus_id);
        $paket = PaketKursus::find($paketKursusId);
        return view('admin.pendaftaran.formulir', compact('kursus', 'paketKursusId', 'paket'));
    }

    
    public function storeDataDiri(Request $request, $kursus_id)
    {
        
        Kursus::findOrFail($kursus_id);

        $validated = $request->validate([
            'nama' => 'required|string',
            'no_hp' => ['required', 'string', 'regex:/^\+?\d{9,15}$/'],
            'email' => ['required', 'email'],
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'paket_kursus_id' => 'required|exists:paket_kursus,id_pkt',
        ]);

        session(['pendaftaran.data_diri' => $validated]);

        
        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        
        return redirect()->route('admin.pendaftaran.jadwal', $kursus_id);
    }

    
    public function storeJadwal(Request $request, $kursus_id)
    {
        
        Kursus::findOrFail($kursus_id);

        $validated = $request->validate([
            'jumlah_pertemuan' => 'required|integer|min:1',
            'tanggal_mulai' => 'required|date',
            'hari' => 'required|array|min:1',
            'jam' => 'required|date_format:H:i',
        ]);

        session([
            'pendaftaran.jadwal' => $validated
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('admin.pendaftaran.fasilitas', $kursus_id);
    }

    
    public function storeFasilitas(Request $request, $kursus_id)
    {
        
        Kursus::findOrFail($kursus_id);

        $validated = $request->validate([
            'fasilitas' => 'required|string', 
        ]);


        session([
            'pendaftaran.fasilitas' => $validated
        ]);

        if ($request->expectsJson()) {
            
            return response()->json(['ok' => true]);
        }

        return redirect()->route('admin.pendaftaran.pembayaran', $kursus_id);
    }

    
    public function storePembayaran(Request $request, $kursus_id, ScheduleGeneratorFlex $gen = null)
{
    
    $validated = $this->validatePembayaran($request);

    
    $dataDiri = session('pendaftaran.data_diri');
    $jadwal = session('pendaftaran.jadwal');
    $fasilitas = session('pendaftaran.fasilitas');

    if (!$dataDiri || !$jadwal || !$fasilitas) {
        return $this->handleIncompleteData($request);
    }

    
    $data = $this->combinePendaftaranData($dataDiri, $jadwal, $fasilitas, $validated, $kursus_id);

    
    return $this->processTransaction($data, $kursus_id, $request);
}

    private function validatePembayaran(Request $request)
    {
        return $request->validate([
            'metode_pembayaran' => 'required|in:cash,transfer',
            'jenis_pembayaran' => 'required|in:lunas,cicil',
            'jumlah_cicilan' => [
                'nullable','integer','min:1',
                'required_if:jenis_pembayaran,cicil',
                'prohibited_unless:jenis_pembayaran,cicil',
            ],
        ]);
    }

    private function handleIncompleteData(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Data pendaftaran tidak lengkap'], 400);
        }
        return redirect()->back()->withErrors(['general' => 'Data pendaftaran tidak lengkap']);
    }

    private function combinePendaftaranData($dataDiri, $jadwal, $fasilitas, $validated, $kursus_id)
    {
        return [
            'kursus_id' => $kursus_id,
            'paket_kursus_id' => $dataDiri['paket_kursus_id'],
            'nama' => $dataDiri['nama'],
            'email' => $dataDiri['email'],
            'no_hp' => $dataDiri['no_hp'],
            'tanggal_lahir' => $dataDiri['tanggal_lahir'],
            'alamat' => $dataDiri['alamat'],
            'jumlah_pertemuan' => $jadwal['jumlah_pertemuan'],
            'tanggal_mulai' => $jadwal['tanggal_mulai'],
            'hari' => json_encode($jadwal['hari']),
            'jam' => $jadwal['jam'],
            'fasilitas' => json_encode($fasilitas['fasilitas']),
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_pembayaran' => $validated['jenis_pembayaran'],
            'jumlah_cicilan' => $validated['jumlah_cicilan'] ?? null,
        ];
    }

    private function processTransaction($data, $kursus_id, Request $request)
    {
        DB::beginTransaction();
        try {
            
            $pendaftaran = Pendaftaran::create($data);

            
            $this->generateSesiLes($pendaftaran, $kursus_id);

            
            $this->createUserAndDetailSiswa($data, $pendaftaran, $request);

            DB::commit();
            session()->forget('pendaftaran');

            if ($request->expectsJson()) {
                return response()->json(['ok' => true, 'redirect' => route('admin.pendaftaran.selesai')]);
            }
            return redirect()->route('admin.pendaftaran.selesai')->with('success', 'Pendaftaran berhasil disimpan');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Error saving pendaftaran', [
                'exception' => $e,
                'kursus_id' => $kursus_id,
                'email' => $data['email'] ?? null,
            ]);

            if ($request->expectsJson()) {
                return response()->json(['error' => 'Terjadi kesalahan saat menyimpan data'], 500);
            }
            return redirect()->back()->withErrors(['general' => 'Terjadi kesalahan saat menyimpan data']);
        }
    }

    private function generateSesiLes($pendaftaran, $kursus_id)
    {
        $hariArr = json_decode((string) $pendaftaran->hari, true);
        if (empty($hariArr)) {
            throw new \RuntimeException('Hari les kosong/tidak valid untuk generate sesi.');
        }

        $gen = app(ScheduleGeneratorFlex::class);

        $tanggalList = $gen->generate(
            $pendaftaran->tanggal_mulai,
            $hariArr,
            (int) $pendaftaran->jumlah_pertemuan
        );

        $payload = collect($tanggalList)->map(function (Carbon $c) use ($pendaftaran) {
            return [
                'pendaftaran_id' => $pendaftaran->id,
                'tanggal' => $c->toDateString(),
                'jam_mulai' => $pendaftaran->jam,
                'status' => 'scheduled',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->all();

        SesiLes::insert($payload);
    }

    private function createUserAndDetailSiswa($data, $pendaftaran, $request)
    {
        $nis = $this->generateUniqueNis();
        $plainPassword = Str::random(12);
        $hashedPassword = Hash::make($plainPassword);

        $user = User::firstOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['nama'],
                'password' => $hashedPassword,
                'role' => 'siswa',
                'email_verified_at' => now(),
            ]
        );

        DetailSiswa::create([
            'pendaftaran_id' => $pendaftaran->id,
            'nis' => $nis,
            'user_id' => $user->id,
            'nama_ortu' => $request->input('nama_ortu', 'Unknown'),
            'status' => 'aktif',
        ]);
    }


    
    public function selesai()
    {
        $pendaftarans = Pendaftaran::with('kursus')->latest()->get();
        return view('admin.pendaftaran.selesai', compact('pendaftarans'));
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
        
        return $year + substr((string) (int) microtime(true), -6);
    }
}
