<?php

namespace App\Http\Controllers;

use App\Models\HistoricalEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoricalEventController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'user') {
            return view('historical_event.dashboard_historical_event');
        }

        return redirect()->route('auth.login');
    }

    public function edit($id)
    {
        $historical_event = HistoricalEvent::find($id);

        // dd($historical_event);

        return view('historical_event.edit_historical_event', compact(['historical_event']));
    }
}
