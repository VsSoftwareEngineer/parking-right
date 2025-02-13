<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrafficInfoController extends Controller
{
    public function index()
    {
        return view('traffic_info');
    }
}
