<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SesiLes;
use App\Models\JadwalFasilitas;
use App\Models\Instruktur;
use App\Models\Pendaftaran;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CalendarController extends Controller
{

    public function events(Request $request)
    {
        $start = $request->query('start');
        $end   = $request->query('end');

        $rows = DB::table('sesi_les as s')
            ->join('pendaftaran as p', 'p.id', '=', 's.pendaftaran_id')
            ->leftJoin('detail_siswa as ds', 'ds.pendaftaran_id', '=', 'p.id')
            ->leftJoin('instrukturs as i', 'i.id', '=', 'ds.instruktur_id')
            ->when($start, fn($q) => $q->whereDate('s.tanggal', '>=', $start))
            ->when($end,   fn($q) => $q->whereDate('s.tanggal', '<=', $end))
            ->select(
                's.id',
                's.tanggal',
                's.jam_mulai',
                's.jam_selesai',
                's.status',
                'p.nama as nama_siswa',
                'i.nama as nama_instruktur'
            )
            ->orderBy('s.tanggal')
            ->orderBy('s.jam_mulai')
            ->get();

        $events = $rows->map(function ($r) {
            $start = $r->tanggal . ($r->jam_mulai ? 'T' . $r->jam_mulai : '');
            $end = $r->jam_selesai ? $r->tanggal . 'T' . $r->jam_selesai : null;

            $title = $r->nama_siswa;
            if ($r->nama_instruktur) {
                $title .= ' - ' . $r->nama_instruktur;
            }


            return [
                'id'    => $r->id,
                'title' => $title,
                'start' => $start,
                'end'   => $end,
                'allDay' => !$r->jam_mulai && !$r->jam_selesai,
                'extendedProps' => [
                    'instruktur' => $r->nama_instruktur ?? 'Belum ada instruktur',
                    'siswa' => $r->nama_siswa,
                    'status' => $r->status,
                ],
            ];
        });

        return response()->json($events);
    }

    public function eventsInstruktur(Request $r)
    {
        $instrukturId = $r->query('instruktur_id');

        $rows = DB::table('sesi_les as s')
            ->join('detail_siswa as ds', 'ds.pendaftaran_id', '=', 's.pendaftaran_id')
            ->join('pendaftaran as p', 'p.id', '=', 's.pendaftaran_id')
            ->leftJoin('instrukturs as i', 'i.id', '=', 'ds.instruktur_id')
            ->when($instrukturId, fn($q) => $q->where('ds.instruktur_id', $instrukturId))
            ->whereNotNull('ds.instruktur_id')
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
                'id'    => $r->id,
                'title' => ($r->nama_instruktur ?? 'Instruktur') . ' – ' . $r->nama_siswa,
                'start' => $start,
                'end'   => $end,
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

    public function eventsFasilitas(Request $request)
    {
        $start = $request->query('start');
        $end   = $request->query('end');

        $rows = DB::table('jadwal_fasilitas as jf')
            ->leftJoin('barang as b', 'b.id_barang', '=', 'jf.barang_id') 
            ->leftJoin('pendaftaran as p', 'p.id', '=', 'jf.pendaftaran_id')
            ->leftJoin('instrukturs as i', 'i.id', '=', 'jf.instruktur_id')
            ->when($start, fn($q) => $q->whereDate('jf.tanggal', '>=', $start))
            ->when($end,   fn($q) => $q->whereDate('jf.tanggal', '<=', $end))
            ->select(
                'jf.id',
                'jf.tanggal',
                'jf.jam_mulai',
                'jf.jam_selesai',
                'jf.judul',
                'jf.keterangan',
                'b.nama_barang',
                'p.nama as nama_siswa',
                'i.nama as nama_instruktur'
            )
            ->orderBy('jf.tanggal')
            ->orderBy('jf.jam_mulai')
            ->get();

        $events = $rows->map(function ($r) {
            $namaFasilitas = $r->nama_barang ?? 'Fasilitas';

            $title = $namaFasilitas;
            if ($r->judul) {
                $title .= ' - ' . $r->judul;
            }

            $start = $r->tanggal . ($r->jam_mulai ? 'T' . $r->jam_mulai : '');
            $end = $r->jam_selesai ? $r->tanggal . 'T' . $r->jam_selesai : null;

            return [
                'id'     => $r->id,
                'title'  => $title,
                'start'  => $start,
                'end'    => $end,
                'allDay' => !$r->jam_mulai && !$r->jam_selesai,
                'extendedProps' => [
                    'description' => $r->keterangan,
                    'instruktur' => $r->nama_instruktur,
                    'siswa' => $r->nama_siswa,
                    'fasilitas' => $namaFasilitas,
                ],
            ];
        });

        return response()->json($events);
    }
}
