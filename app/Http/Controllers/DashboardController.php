<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $user = Session::get('user');

        // Arahkan berdasarkan role
        if ($user->role === 'admin') {
            return view('dashboard.admin');
        }

        return view('dashboard.operator');
    }
}
