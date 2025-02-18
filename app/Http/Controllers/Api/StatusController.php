<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Statuses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        // Check for Authorization header
        $authorizationHeader = $request->header('Authorization');
        if (!$authorizationHeader || !str_starts_with($authorizationHeader, 'Bearer ')) {
            return response()->view('errors.forbidden', [
                'success' => false,
                'message' => 'Authorization header missing or invalid. Please provide a valid Bearer token.',
            ], 401);
        }

        // Extract token from Authorization header
        $token = substr($authorizationHeader, 7);

        // Validate the token in the cache
        if (!Cache::has($token)) {
            return response()->view('errors.forbidden', [
                'success' => false,
                'message' => 'Invalid or expired token. Please generate a new token.',
            ], 401);
        }

        // Fetch the list of parking rights
        $list = Statuses::all();

        // Transform the collection into an array
        $data = $list->map(function ($statusOrikan) {
            return [
                'machineId' => $statusOrikan->machineId,
                'status' => $statusOrikan->status,
                'time' => $statusOrikan->time,
                'error_flags' => $statusOrikan->error_flags,
                'warning_flags' => $statusOrikan->warning_flags,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'All Statuses Data Received',
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        // Check for Authorization header
        $authorizationHeader = $request->header('Authorization');
        if (!$authorizationHeader || !str_starts_with($authorizationHeader, 'Bearer ')) {
            return response()->view('errors.forbidden', [
                'success' => false,
                'message' => 'Authorization header missing or invalid. Please provide a valid Bearer token.',
            ], 401);
        }

        // Extract token from Authorization header
        $token = substr($authorizationHeader, 7);

        // Validate the token in the cache
        if (!Cache::has($token)) {
            return response()->view('errors.forbidden', [
                'success' => false,
                'message' => 'Invalid or expired token. Please generate a new token.',
            ], 401);
        }

        // Accept empty request (Heartbeat/Ping)
        if ($request->isMethod('post') && empty($request->all())) {
            return response()->json(['message' => 'Heartbeat received'], 200);
        }

        // Validate request
        $validate = $request->validate([
            'machine_id' => 'required|string',
            'status' => 'required|in:Inactive,OK,Warning,Error,Repair',
            'time' => 'required|date',
            'error_flags' => 'nullable|integer',
            'warning_flags' => 'nullable|integer',
        ]);

        $stat = Statuses::create([
            'machine_id' => $validate['machine_id'],
            'status' => $validate['status'],
            'time' => $validate['time'],
            'error_flags' => $validate['error_flags'] ?? null,
            'warning_flags' => $validate['warning_flags'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Successfully Created Status in Databases',
            'data' => $stat,
        ], 201);
    }
}
