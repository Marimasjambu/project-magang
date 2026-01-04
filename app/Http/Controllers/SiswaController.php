<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Sertifikat;
use App\Models\SesiLes;

class SiswaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->detailSiswa && $user->detailSiswa->status != 'aktif') {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Akun siswa tidak aktif!');
        }

        $detailSiswa = $user?->detailSiswa;
        $statusSertifikat = 'Pending';

        if ($detailSiswa && $detailSiswa->sertifikat) {
            $statusSertifikat = ucfirst($detailSiswa->sertifikat->status);
        }

        $hasGrades = false;
        if ($detailSiswa) {
            $hasGrades = $detailSiswa->nilai_sikap || $detailSiswa->nilai_tugas ||
                $detailSiswa->nilai_teori || $detailSiswa->nilai_praktik;
        }

        $progressPercentage = 0;
        $progressMessage = 'Data progres belum tersedia.';

        if ($detailSiswa) {
            $pendaftaranId = $detailSiswa->pendaftaran_id;

            $totalSessions = SesiLes::where('pendaftaran_id', $pendaftaranId)->count();
            $completedSessions = SesiLes::where('pendaftaran_id', $pendaftaranId)
                ->where('status', 'selesai')
                ->count();

            if ($totalSessions > 0) {
                $progressPercentage = (int) min(100, round(($completedSessions / $totalSessions) * 100));
                $progressMessage = "Sudah mengikuti {$completedSessions} dari {$totalSessions} pertemuan.";
            } else {
                $status = strtolower($detailSiswa->status ?? '');
                $progressPercentage = match ($status) {
                    'lulus', 'alumni' => 100,
                    'aktif' => 65,
                    'berhenti' => 25,
                    default => 40,
                };
                $progressMessage = 'Progres estimasi berdasarkan status kelas.';
            }
        }

        return view('siswa.index', compact(
            'statusSertifikat',
            'hasGrades',
            'detailSiswa',
            'progressPercentage',
            'progressMessage'
        ));
    }

    public function nilai()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $detailSiswa = $user->detailSiswa;

        if (!$detailSiswa) {
            return redirect()->route('siswa')->with('error', 'Data siswa tidak ditemukan.');
        }

        $nilai_akhir = null;
        if (
            $detailSiswa->nilai_sikap &&
            $detailSiswa->nilai_tugas &&
            $detailSiswa->nilai_teori &&
            $detailSiswa->nilai_praktik
        ) {
            $nilai_akhir = ($detailSiswa->nilai_sikap * 0.1) +
                ($detailSiswa->nilai_tugas * 0.2) +
                ($detailSiswa->nilai_teori * 0.2) +
                ($detailSiswa->nilai_praktik * 0.5);
        }

        return view('siswa.nilai', compact('detailSiswa', 'nilai_akhir'));
    }

    public function jadwalKelas()
    {
        $detailSiswa = Auth::user()?->detailSiswa;
        abort_if(!$detailSiswa, 404);

        return view('siswa.jadwal', compact('detailSiswa'));
    }

    public function jadwalEvents()
    {
        $detailSiswa = Auth::user()?->detailSiswa;
        if (!$detailSiswa) {
            return response()->json([]);
        }

        $sessions = SesiLes::with(['detailSiswa.instruktur'])
            ->where('pendaftaran_id', $detailSiswa->pendaftaran_id)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $events = $sessions->values()->map(function ($session, $index) {
            $meetingNumber = $session->pertemuan_ke ?? ($index + 1);
            $date = optional($session->tanggal)->format('Y-m-d');
            $start = $date . ($session->jam_mulai ? 'T' . $session->jam_mulai : '');
            $end = $session->jam_selesai ? $date . 'T' . $session->jam_selesai : null;

            $instruktur = optional(optional($session->detailSiswa)->instruktur)->nama
                ?? optional(optional($session->detailSiswa)->instruktur)->user->name
                ?? 'Instruktur';

            return [
                'id' => $session->id,
                'title' => 'Pertemuan ' . $meetingNumber,
                'start' => $start,
                'end' => $end,
                'allDay' => !$session->jam_mulai && !$session->jam_selesai,
                'backgroundColor' => $session->status === 'selesai' ? '#22c55e' : '#3d56d6',
                'borderColor' => 'transparent',
                'extendedProps' => [
                    'instruktur' => $instruktur,
                    'status' => ucfirst($session->status ?? 'Terjadwal'),
                    'jam_mulai' => $session->jam_mulai,
                    'jam_selesai' => $session->jam_selesai,
                    'materi' => $session->materi ?? null,
                ],
            ];
        });

        return response()->json($events);
    }
}
