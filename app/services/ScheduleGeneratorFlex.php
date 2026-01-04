<?php

// app/Services/ScheduleGeneratorFlex.php
namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class ScheduleGeneratorFlex
{
    /** @return Collection<Carbon> */
    public function generate($startDate, array $hari, int $count): Collection
    {
        if ($count < 1) {
            throw new \InvalidArgumentException('Jumlah pertemuan harus >= 1');
        }

        $map = [
            '1'=>1,'2'=>2,'3'=>3,'4'=>4,'5'=>5,'6'=>6,'7'=>7,
            'senin'=>1,'selasa'=>2,'rabu'=>3,'kamis'=>4,'jumat'=>5,"jum'at"=>5,'sabtu'=>6,'minggu'=>7,
            'mon'=>1,'tue'=>2,'wed'=>3,'thu'=>4,'fri'=>5,'sat'=>6,'sun'=>7,
        ];

        // Normalisasi hari -> set angka ISO (1=Senin ... 7=Minggu)
        $daysIso = collect($hari)->map(function($d) use ($map){
            if (is_numeric($d)) return (int) $d;
            $key = strtolower(trim((string)$d));
            return $map[$key] ?? null;
        })->filter()->unique()->sort()->values()->all();

        if (empty($daysIso)) {
            throw new \InvalidArgumentException('Daftar hari kosong/tidak valid.');
        }

        $results = collect();
        $date    = Carbon::parse($startDate)->startOfDay();
        
        // Iterasi harian sampai jumlah pertemuan terpenuhi
        while ($results->count() < $count) {
            if (in_array($date->isoWeekday(), $daysIso, true)) {
                $results->push($date->copy());
            }
            $date->addDay();
        }

        return $results;
    }

}
