<?php

namespace App\Http\Controllers;

use App\Imports\TrafficImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UploadFileController extends Controller
{
    public function import(Request $request)
    {
        ini_set('max_execution_time', 0); // 0 means no time limit
        ini_set('memory_limit', '-1'); // Unlimited memory (optional for big files)

        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048'
        ]);

        Excel::import(new TrafficImport, $request->file('file'));

        return redirect()->back()->with('success', 'Excel imported successfully.');
    }
}
