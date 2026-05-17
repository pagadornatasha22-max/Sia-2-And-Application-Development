<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (strtolower(trim($user->role)) === 'admin') {
            return view('admin.dashboard', compact('user'));
        }

        return view('user.dashboard', compact('user'));
    }
}