<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Tampilkan form edit profile
     */
    public function edit()
    {
        $user = session('user');

        if(!$user) return redirect('/login');

        return view('auth.profile-edit', compact('user'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $user = session('user');
        if(!$user) return redirect('/login');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $u = User::find($user->id);
        $u->name = $request->name;
        $u->email = $request->email;

        if($request->password){
            $u->password = Hash::make($request->password);
        }

        $u->save();

        // update session
        session(['user' => $u]);

        return back()->with('success', 'Profile berhasil diperbarui');
    }

    /**
     * Hapus akun
     */
    public function destroy(Request $request)
    {
        $user = session('user');
        if(!$user) return redirect('/login');

        $request->validate([
            'password' => 'required',
        ]);

        $u = User::find($user->id);

        if(!Hash::check($request->password, $u->password)){
            return back()->withErrors(['password' => 'Password salah']);
        }

        $u->delete();

        // logout
        session()->forget('user');

        return redirect('/login')->with('success', 'Akun berhasil dihapus');
    }
}
