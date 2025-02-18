<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PbpRegistrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PbpRegistrationsController extends Controller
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
        $list = PbpRegistrations::all();

        return response()->json([
            'success' => true,
            'message' => 'All PBP Registrations Data Received',
            'data' => $list,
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
            'machineId' => 'required|string',
            'txnId' => 'required|integer',
            'purchaseTime' => 'required|date',
            'startTime' => 'required|date',
            'expiryTime' => 'required|date|after:start_time',
            'plate' => 'required|string',
            'mop' => 'required|in:Unknown,Cash,Phone,Credit Card',
            'amount' => 'required|numeric|between:0,9999999.9999',
            'tariffType' => 'required|string',
            'customData' => 'nullable|json',
        ]);

        $pbp = PbpRegistrations::create($validate);

        return response()->json([
            'success' => true,
            'message' => 'Successfully Created PBP Registration in Databases',
            'data' => $pbp,
        ], 201);
    }

    public function show($id, Request $request)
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

        return response()->json([
            'success' => true,
            'data' => PbpRegistrations::findOrFail($id),
        ], 200);
    }
}
