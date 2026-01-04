<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalFasilitas;
use App\Models\Instruktur;
use App\Models\Pendaftaran;
use App\Models\Barang;

class FasilitasJadwalController extends Controller
{
    public function index()
    {
        return view('admin.jadwal.fasilitas.index');
    }

    public function edit($id)
    {
        $jadwal = JadwalFasilitas::findOrFail($id);
        $barangs     = Barang::select('id_barang', 'nama_barang')->orderBy('nama_barang')->get();
        $siswa       = Pendaftaran::select('id', 'nama')->orderBy('nama')->get();
        $instrukturs = Instruktur::select('id', 'nama')->orderBy('nama')->get();
        return view('admin.jadwal.fasilitas.edit', compact('jadwal', 'barangs', 'siswa', 'instrukturs'));
    }

    public function update(Request $r, $id)
    {
        if ($r->jam_mulai) $r->merge(['jam_mulai' => substr($r->jam_mulai, 0, 5)]);
        if ($r->jam_selesai) {
            $val = substr($r->jam_selesai, 0, 5);
            if ($val === '00:00') {
                $r->merge(['jam_selesai' => null]);
            } else {
                $r->merge(['jam_selesai' => $val]);
            }
        }
        $data = $r->validate([
            'barang_id'      => 'required|exists:barang,id_barang',
            'tanggal'        => 'required|date',
            'jam_mulai'      => 'nullable|date_format:H:i',
            'jam_selesai'    => 'nullable|date_format:H:i|after:jam_mulai',
            'judul'          => 'required|string|max:255',
            'keterangan'     => 'nullable|string',
            'pendaftaran_id' => 'nullable|exists:pendaftaran,id',
            'instruktur_id'  => 'nullable|exists:instrukturs,id',
        ]);

        $exists = JadwalFasilitas::where('barang_id', $data['barang_id'])
            ->where('tanggal', $data['tanggal'])
            ->where('id', '!=', $id)
            ->where(function ($q) use ($data) {
                if (!empty($data['jam_mulai']) && !empty($data['jam_selesai'])) {
                    $q->where(function ($qq) use ($data) {
                        $qq->where('jam_mulai', '<', $data['jam_selesai'])
                            ->where('jam_selesai', '>', $data['jam_mulai']);
                    });
                } else {
                    $q->whereNotNull('id');
                }
            })
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['jam_mulai' => 'Bentrok dengan booking lain pada fasilitas & tanggal yang sama.'])
                ->withInput();
        }

        $jadwal = JadwalFasilitas::findOrFail($id);
        $jadwal->update($data);

        return redirect()
            ->route('admin.jadwal.fasilitas')
            ->with('success', 'Booking fasilitas berhasil diupdate.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalFasilitas::findOrFail($id);
        $jadwal->delete();
        return redirect()->route('admin.jadwal.fasilitas')->with('success', 'Booking fasilitas berhasil dihapus.');
    }

    public function create()
    {
        $barangs     = Barang::select('id_barang', 'nama_barang')->orderBy('nama_barang')->get();
        $siswa       = Pendaftaran::select('id', 'nama')->orderBy('nama')->get();
        $instrukturs = Instruktur::select('id', 'nama')->orderBy('nama')->get();

        return view('admin.jadwal.fasilitas.create', compact('barangs', 'siswa', 'instrukturs'));
    }

    public function store(Request $r)
    {
        if ($r->jam_mulai) $r->merge(['jam_mulai' => substr($r->jam_mulai, 0, 5)]);
        if ($r->jam_selesai) {
            $val = substr($r->jam_selesai, 0, 5);
            if ($val === '00:00') {
                $r->merge(['jam_selesai' => null]);
            } else {
                $r->merge(['jam_selesai' => $val]);
            }
        }
        $data = $r->validate([
            'barang_id'      => 'required|exists:barang,id_barang',
            'tanggal'        => 'required|date',
            'jam_mulai'      => 'nullable|date_format:H:i',
            'jam_selesai'    => 'nullable|date_format:H:i|after:jam_mulai',
            'judul'          => 'required|string|max:255',
            'keterangan'     => 'nullable|string',
            'pendaftaran_id' => 'nullable|exists:pendaftaran,id',
            'instruktur_id'  => 'nullable|exists:instrukturs,id',
        ]);

        $exists = JadwalFasilitas::where('barang_id', $data['barang_id'])
            ->where('tanggal', $data['tanggal'])
            ->where(function ($q) use ($data) {
                if (!empty($data['jam_mulai']) && !empty($data['jam_selesai'])) {
                    $q->where(function ($qq) use ($data) {
                        $qq->where('jam_mulai', '<', $data['jam_selesai'])
                            ->where('jam_selesai', '>', $data['jam_mulai']);
                    });
                } else {
                    $q->whereNotNull('id');
                }
            })
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['jam_mulai' => 'Bentrok dengan booking lain pada fasilitas & tanggal yang sama.'])
                ->withInput();
        }

        JadwalFasilitas::create($data);

        return redirect()
            ->route('admin.jadwal.fasilitas')
            ->with('success', 'Booking fasilitas berhasil disimpan.');
    }

    public function events(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');

        $query = JadwalFasilitas::with(['barang', 'pendaftaran', 'instruktur']);

        if ($start) {
            $query->whereDate('tanggal', '>=', date('Y-m-d', strtotime($start)));
        }
        if ($end) {
            $query->whereDate('tanggal', '<=', date('Y-m-d', strtotime($end)));
        }

        $jadwals = $query->get();

        $events = $jadwals->map(function ($j) {
            $start = $j->jam_mulai
                ? $j->tanggal . 'T' . $j->jam_mulai
                : $j->tanggal;

            $end = $j->jam_selesai
                ? $j->tanggal . 'T' . $j->jam_selesai
                : null;

            $title = $j->barang ? $j->barang->nama_barang : $j->judul;

            return [
                'id'     => $j->id,
                'title'  => $title,
                'start'  => $start,
                'end'    => $end,
                'display' => 'list-item',
                'backgroundColor' => '#4e73df',
                'borderColor' => '#4e73df',
                'textColor' => '#ffffff', 
                'allDay' => !$j->jam_mulai && !$j->jam_selesai,
                'extendedProps' => [
                    'description' => $j->keterangan,
                    'instruktur' => $j->instruktur?->nama,
                    'siswa' => $j->pendaftaran?->nama,
                    'fasilitas' => $j->barang?->nama_barang,
                    'judul' => $j->judul,
                ],
            ];
        });

        return response()->json($events);
    }

    public function listBarang()
    {
        return Barang::select('id_barang as id', 'nama_barang as nama')
            ->orderBy('nama_barang')
            ->get();
    }
}