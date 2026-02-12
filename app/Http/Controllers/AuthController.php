<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ================= LOGIN FORM =================
    public function showLogin()
    {
        // Kalau sudah login, langsung ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard.home');
        }

        return view('auth.login');
    }

    // ================= PROSES LOGIN =================
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email atau password salah');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard.home');
    }

    // ================= REGISTER FORM =================
    public function showRegister()
    {
        // Jika admin sudah ada → register tidak bisa diakses
        $adminExists = User::where('role', 'admin')->exists();

        if ($adminExists) {
            abort(404);
        }

        return view('auth.register');
    }

    // ================= PROSES REGISTER =================
    public function register(Request $request)
    {
        // Cek apakah admin sudah ada
        $adminExists = User::where('role', 'admin')->exists();

        if ($adminExists) {
            abort(404);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        // Paksa hanya membuat admin pertama
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('login')
            ->with('success', 'Admin berhasil dibuat. Silakan login.');
    }

    // ================= LOGOUT =================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
