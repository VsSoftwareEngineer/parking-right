<?php

namespace App\Http\Controllers;

use App\Models\TrafficManagement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TrafficManagementController extends Controller
{
    function index()
    {
        if (Auth::user()->role == 'user') {
            return view('traffic_management.current_traffic_management');
        }

        return redirect()->route('auth.login');
    }

    function archived()
    {
        if (Auth::user()->role == 'user') {
            return view('traffic_management.archived_traffic_management');
        }

        return redirect()->route('auth.login');
    }
}
