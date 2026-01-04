<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KelolaAdminController extends Controller
{

    public function index()
    {
        $users = User::where('role', 'admin')
            ->latest()
            ->paginate(10);

        $totalAdmin = User::where('role', 'admin')->count();

        return view('atasan.tambahadmin.index', compact(
            'users',
            'totalAdmin'
        ));
    }


    public function create()
    {
        return view('atasan.tambahadmin.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        
        $user->sendEmailVerificationNotification();

        
        Admin::create([
            'user_id' => $user->id,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('atasan.tambahadmin.index')->with('success', 'Admin berhasil ditambahkan dan email verifikasi telah dikirim.');
    }


    public function show(User $user)
    {
        return view('atasan.tambahadmin.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('atasan.tambahadmin.edit', compact('user'));
    }


    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        
        if ($request->role === 'admin') {
            $user->admin()->updateOrCreate(
                ['user_id' => $user->id],
                ['no_hp' => $request->no_hp]
            );
        }

        return redirect()->route('atasan.tambahadmin.index')->with('success', 'User berhasil diperbarui.');
    }


    public function destroy(User $user)
    {
        
        if ($user->role === 'atasan') {
            return redirect()->route('atasan.tambahadmin.index')->with('error', 'Tidak dapat menghapus user atasan.');
        }

        
        if ($user->admin) {
            $user->admin->delete();
        }

        $user->delete();

        return redirect()->route('atasan.tambahadmin.index')->with('success', 'User berhasil dihapus.');
    }


    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('atasan.tambahadmin.index')->with('success', 'Password berhasil direset.');
    }
}
