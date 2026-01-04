<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DetailSiswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    public function index()
    {
        return view('user.index');
    }

    public function updateOrInsertUser($nis, $tanggal_lahir)
    {

        $detailSiswa = DetailSiswa::where('nis', $nis)->first();

        if (!$detailSiswa) {
            return response()->json(['error' => 'Siswa tidak ditemukan'], 404);
        }

        $tglLahir = Carbon::parse($tanggal_lahir);
        $password = $tglLahir->format('dmy');  
        $hashedPassword = Hash::make($password); 


        $user = User::updateOrInsert(
            ['nis' => $nis], 
            [
                'name' => $detailSiswa->nama,
                'password' => $hashedPassword,
                'role' => 'siswa', 
                'email_verified_at' => now(),
            ]
        );

        return response()->json(['success' => 'User berhasil diperbarui atau ditambahkan']);
    }

}
