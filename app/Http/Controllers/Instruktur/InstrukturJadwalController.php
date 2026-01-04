<?php

namespace App\Http\Controllers\Instruktur;

use App\Http\Controllers\Controller;
use App\Models\SesiLes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InstrukturJadwalController extends Controller
{
    public function index()
    {
        return view('instruktur.jadwal.index');
    }

    public function events(Request $request)
    {
        $userId = Auth::id();
        $instruktur = \App\Models\Instruktur::where('user_id', $userId)->first();

        if (!$instruktur) {
            return response()->json([]);
        }

        $instrukturId = $instruktur->getKey();
        $start = $request->query('start');
        $end = $request->query('end');

        $rows = DB::table('sesi_les as s')
            ->join('detail_siswa as ds', 'ds.pendaftaran_id', '=', 's.pendaftaran_id')
            ->join('pendaftaran as p', 'p.id', '=', 's.pendaftaran_id')
            ->leftJoin('instrukturs as i', 'i.id', '=', 'ds.instruktur_id')
            ->where('ds.instruktur_id', $instrukturId)
            ->when($start, fn($q) => $q->whereDate('s.tanggal', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('s.tanggal', '<=', $end))
            ->select(
                's.id',
                's.tanggal',
                's.jam_mulai',
                's.jam_selesai',
                's.status',
                'p.nama as nama_siswa',
                'i.nama as nama_instruktur',
                'ds.instruktur_id'
            )
            ->orderBy('s.tanggal')
            ->orderBy('s.jam_mulai')
            ->get();

        $events = $rows->map(function ($r) {
            $start = $r->tanggal . ($r->jam_mulai ? 'T' . $r->jam_mulai : '');
            $end = $r->jam_selesai ? $r->tanggal . 'T' . $r->jam_selesai : null;

            return [
                'id' => $r->id,
                'title' => $r->nama_siswa,
                'start' => $start,
                'end' => $end,
                'display' => 'list-item',
                'backgroundColor' => '#4e73df',
                'borderColor' => '#4e73df',
                'textColor' => '#ffffff',
                'allDay' => !$r->jam_mulai && !$r->jam_selesai,
                'extendedProps' => [
                    'instruktur' => $r->nama_instruktur,
                    'siswa' => $r->nama_siswa,
                    'status' => $r->status,
                ],
            ];
        });

        return response()->json($events);
    }

    public function edit($id)
    {
        $sesiLes = SesiLes::with(['pendaftaran', 'detailSiswa.instruktur'])->findOrFail($id);
        
        $userId = Auth::id();
        $instruktur = \App\Models\Instruktur::where('user_id', $userId)->first();
        
        if (!$instruktur || $sesiLes->detailSiswa->instruktur_id != $instruktur->getKey()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit jadwal ini.');
        }

        return view('instruktur.jadwal.edit', compact('sesiLes'));
    }

    public function update(Request $request, $id)
    {
        $sesiLes = SesiLes::with('detailSiswa')->findOrFail($id);
        
        $userId = Auth::id();
        $instruktur = \App\Models\Instruktur::where('user_id', $userId)->first();
        
        if (!$instruktur || $sesiLes->detailSiswa->instruktur_id != $instruktur->getKey()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit jadwal ini.');
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'nullable|after:jam_mulai',
            'keterangan' => 'nullable|string',
        ]);

        $sesiLes->update([
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'keterangan' => $validated['keterangan'],
        ]);

        return redirect()->route('instruktur.jadwal.index')->with('success', 'Jadwal berhasil diperbarui');
    }
}