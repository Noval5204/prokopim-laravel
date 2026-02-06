<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan form register
     */
    public function showRegister()
    {
        // jika admin sudah ada, sembunyikan pilihan admin
        $adminExists = User::where('role', 'admin')->exists();
        return view('auth.register', compact('adminExists'));
    }

    /**
     * Simpan user baru
     */
    public function register(Request $request)
    {
        // validasi form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,operator',
        ]);

        // cek kalau admin sudah ada
        if($request->role == 'admin' && User::where('role', 'admin')->exists()) {
            return back()->withErrors(['role' => 'Admin sudah terdaftar']);
        }

        // simpan ke database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat');
    }

    /**
     * Tampilkan form login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if(!$user || !Hash::check($request->password, $user->password)){
            return back()->withErrors(['email' => 'Email atau password salah']);
        }

        // simpan session
        session(['user' => $user]);

        // redirect berdasarkan role
        if($user->role == 'admin') return redirect('/dashboard/admin');
        return redirect('/dashboard/operator');
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }
}
