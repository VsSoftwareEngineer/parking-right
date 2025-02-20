<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LprCaptures;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LprCapturesController extends Controller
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
        $list = LprCaptures::all();

        return response()->json([
            'success' => true,
            'message' => 'All Parkman LPR Captures Received',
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
            'captureId' => 'required|unique:lpr_captures,captureId',
            'direction' => 'required|in:Entry,Exit,Unknown',
            'active' => 'required|boolean',
            'entryMachineId' => 'nullable|string',
            'entryTime' => 'nullable|date',
            'entryCameraName' => 'nullable|string',
            'exitMachineId' => 'nullable|string',
            'exitTime' => 'nullable|date',
            'exitCameraName' => 'nullable|string',
            'tariffType' => 'nullable|string',
            'customData' => 'nullable|string',
        ]);

        $lpr = LprCaptures::create($validate);

        return response()->json([
            'success' => true,
            'message' => 'Successfully Created LPR Captures in Databases',
            'data' => $lpr,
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
            'data' => LprCaptures::findOrFail($id),
        ], 200);
    }

    public function update(Request $request, $id)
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

        $lpr = LprCaptures::find($id);

        if ($lpr) {
            $lpr->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Successfully Updated LPR Capture Data',
                'data' => $lpr,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Not Exist',
        ], 404);
    }

    public function destroy($id, Request $request)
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

        $lpr = LprCaptures::find($id);

        if ($lpr) {
            $lpr->destroy();

            return response()->json([
                'success' => true,
                'message' => 'Successfully Deleted LPR Capture Data',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Not Exist',
        ], 404);
    }
}
