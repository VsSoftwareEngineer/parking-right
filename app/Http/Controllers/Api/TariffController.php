<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tariff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TariffController extends Controller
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
        $list = Tariff::all();

        return response()->json([
            'success' => true,
            'message' => 'All Tariffs Data Received',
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

        // Validate request
        $validate = $request->validate([
            'name' => 'required|string',
            'xml' => 'required|string'
        ]);

        $tariff = Tariff::create([
            'name' => $validate['name'],
            'xml' => $validate['xml'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Successfully Created Tariff in Databases',
            'data' => $tariff,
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
            'data' => Tariff::findOrFail($id),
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

        $tariff = Tariff::find($id);

        if ($tariff) {
            $tariff->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Successfully Updated Tariff Data',
                'data' => $tariff,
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

        $tariff = Tariff::find($id);

        if ($tariff) {
            $tariff->destroy();

            return response()->json([
                'success' => true,
                'message' => 'Successfully Deleted Tariff Data',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Not Exist',
        ], 404);
    }
}
