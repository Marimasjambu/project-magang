<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Models\DetailSiswa;
use App\Notifications\VerifyEmail as NotificationsVerifyEmail;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
    public function auth()
    {
        return view('auth');
    }

    public function register(Request $request)
    {
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'nis' => 'required|unique:detail_siswa,nis',
            'password' => 'required|min:6|confirmed',
        ]);

        try {
            
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'siswa', 
            ]);

            
            $detailSiswa = DetailSiswa::create([
                'nis' => $request->nis,
                'user_id' => $user->id,  
                'nama_ortu' => $request->input('nama_ortu'),
                'status' => 'aktif',
            ]);

            return redirect()->route('auth')->with('success', 'Berhasil Mendaftar!');
        } catch (\Exception $e) {
            return redirect()->route('auth')->with('error', 'Gagal Mendaftar! ' . $e->getMessage());
        }
    }



    public function login(Request $request)
    {
        
        $request->validate([
            'login' => 'required|string',  
            'password' => 'required|min:6', 
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            
            if (Auth::attempt(['email' => $login, 'password' => $password])) {
                if (Auth::user()->email_verified_at) {
                    
                    $request->session()->regenerate();

                    switch (Auth::user()->role) {
                        case 'admin':
                            return redirect()->route('admin')->with('success', 'Selamat Datang Admin!');
                        case 'instruktur':
                            return redirect()->route('instruktur.index')->with('success', 'Selamat Datang Instruktur!');
                        case 'atasan':
                            return redirect()->route('atasan')->with('success', 'Selamat Datang Atasan!');
                        default:
                            Auth::logout();
                            return redirect()->route('login')->with('error', 'Role tidak dikenali!');
                    }
                } else {
                    return redirect()->route('login')->with('error', 'Email belum diverifikasi!');
                }
            } else {
                return redirect()->route('login')->with('error', 'Email atau password salah!');
            }
        } else {
            $siswa = DetailSiswa::where('nis', $login)->first();

            if ($siswa) {
                if ($siswa->status != 'aktif') {
                    return redirect()->route('login')->with('error', 'Akun siswa tidak aktif!');
                }
        
                $user = User::find($siswa->user_id);  

                if ($user) {
                    
                    if (Hash::check($password, $user->password)) {
                        Auth::loginUsingId($user->id); 

                        $request->session()->regenerate();

                        return redirect()->route('siswa')->with('success', 'Selamat Datang Siswa!');
                    }

                    $siswa->loadMissing('pendaftaran');
                    $tanggalLahir = optional($siswa->pendaftaran)->tanggal_lahir;

                    if ($tanggalLahir) {
                        try {
                            $dobPass = \Carbon\Carbon::parse($tanggalLahir)->format('dmY');
                        } catch (\Throwable $e) {
                            $dobPass = null;
                        }

                        if ($dobPass && $password === $dobPass) {
                            $user->forceFill(['password' => Hash::make($password)])->save();

                            Auth::loginUsingId($user->id);
                            $request->session()->regenerate();
                            return redirect()->route('siswa')->with('success', 'Selamat Datang Siswa!');
                        }
                    }

                    return redirect()->route('login')->with('error', 'Password yang Anda masukkan salah!');
                } else {
                    return redirect()->route('login')->with('error', 'NIS tidak ditemukan!');
                }
            } else {
                return redirect()->route('login')->with('error', 'NIS tidak ditemukan!');
            }
        }
    }



    public function verify($id, $hash)
    {
        $user = User::findOrFail($id);

        if (sha1($user->getEmailForVerification()) !== $hash) {
            return redirect()->route('auth')->with('error', 'link verifikasi tidak valid!');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('auth')->with('success', 'Akun anda sudah terverifikasi');
        }

        if ($user->markEmailAsVerified()) {
            return redirect()->route('auth')->with('success', 'Akun anda berhasil diverifikasi');
        }

        return redirect()->route('auth')->with('error', 'Gagal verifikasi email');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            return $status === Password::RESET_LINK_SENT
                ? back()->with(['status' => __($status)])
                : back()->withErrors(['email' => __($status)]);
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim link reset: ' . $e->getMessage()]);
        }
    }

    public function showResetPasswordForm($token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => request('email')]);
    }

    public function resetPassword(Request $request)
    {
        
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);


        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
                
                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('auth')->with('status', 'Password berhasil diubah!')
            : back()->withErrors(['email' => [__($status)]]);
    }


    public function Logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
