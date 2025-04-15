<?php

namespace App\Http\Controllers;

use App\Imports\TrafficImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UploadFileController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048'
        ]);

        Excel::import(new TrafficImport, $request->file('file'));

        return redirect()->back()->with('success', 'Excel imported successfully.');
    }
}
