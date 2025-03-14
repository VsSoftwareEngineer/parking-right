<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PowerBiController extends Controller
{
    function index()
    {
        if (Auth::user()->role == 'user') {
            return view('power_bi');
        }

        return redirect()->route('auth.login');
    }
}
