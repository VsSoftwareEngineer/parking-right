<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DevicesController extends Controller
{
    public function index(Request $request)
    {
        // Check for Authorization header
        $authorizationHeader = $request->header('Authorization');
        if (!$authorizationHeader || !str_starts_with($authorizationHeader, 'Basic ')) {
            return response()->json([
                'success' => false,
                'message' => 'Authorization header missing or invalid. Please provide valid Basic Authentication credentials.',
            ], 401);
        }

        // Extract and decode credentials from Basic Auth
        $encodedCredentials = substr($authorizationHeader, 6);
        $decodedCredentials = base64_decode($encodedCredentials);

        if (!$decodedCredentials || !str_contains($decodedCredentials, ':')) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Basic Authentication format. Use email:password.',
            ], 401);
        }

        // Split into email and password
        [$email, $password] = explode(':', $decodedCredentials, 2);

        // Fetch user from database
        $user = User::where('email', $email)->first();

        // Validate email and password
        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        // Fetch the list of devices
        $list = Device::all();

        // Transform the collection into an array
        $data = $list->map(function ($deviceOriken) {
            return [
                'deviceId' => $deviceOriken->deviceId,
                'active' => $deviceOriken->active,
                'machineId' => $deviceOriken->machineId,
                'serialNumber' => $deviceOriken->serialNumber,
                'description' => $deviceOriken->description,
                'model' => $deviceOriken->model,
                'areaName' => $deviceOriken->areaName,
                'precinctName' => $deviceOriken->precinctName,
                'locationName' => $deviceOriken->locationName,
                'tariffName' => $deviceOriken->tariffName,
                'controlledSpaces' => $deviceOriken->controlledSpaces,
                'latitude' => $deviceOriken->latitude,
                'longitude' => $deviceOriken->longitude,
                'pbpZoneName' => $deviceOriken->phpZoneName,
                'pbpLocationName' => $deviceOriken->phpLocationName,
                'coinsTinSize' => $deviceOriken->coinsTinSize,
                'notesTinSize' => $deviceOriken->notesTinSize,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'All Devices Data Received',
            'data' => $data,
        ]);
    }

    public function deviceStore(Request $request)
    {
        // Check for Authorization header
        $authorizationHeader = $request->header('Authorization');
        if (!$authorizationHeader || !str_starts_with($authorizationHeader, 'Basic ')) {
            return response()->json([
                'success' => false,
                'message' => 'Authorization header missing or invalid. Please provide valid Basic Authentication credentials.',
            ], 401);
        }

        // Extract and decode credentials from Basic Auth
        $encodedCredentials = substr($authorizationHeader, 6);
        $decodedCredentials = base64_decode($encodedCredentials);

        if (!$decodedCredentials || !str_contains($decodedCredentials, ':')) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Basic Authentication format. Use email:password.',
            ], 401);
        }

        // Split into email and password
        [$email, $password] = explode(':', $decodedCredentials, 2);

        // Fetch user from database
        $user = User::where('email', $email)->first();

        // Validate email and password
        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        $validate = $request->validate([
            'active' => 'nullable|string|max:255',
            'machineId' => 'required|string|max:32',
            'serialNumber' => 'required|string|max:32',
            'description' => 'nullable|string|max:255',
            'model' => 'required|string|max:32',
            'areaName' => 'required|string|max:50',
            'precinctName' => 'required|string|max:50',
            'locationName' => 'required|string|max:50',
            'tariffName' => 'required|string|max:50',
            'controlledSpaces' => 'required|integer',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'pbpZoneName' => 'nullable|string|max:50',
            'pbpLocationName' => 'nullable|string|max:50',
            'coinsTinSize' => 'required|numeric',
            'notesTinSize' => 'nullable|numeric',
        ]);

        // Generate a UUID for parking_id
        $deviceId = (string) Str::uuid();

        $device = Device::create([
            'deviceId' => $deviceId,
            'active' => $validate['active'] ?? null,
            'machineId' => $validate['machineId'],
            'serialNumber' => $validate['serialNumber'],
            'description' => $validate['description'] ?? null,
            'model' => $validate['model'],
            'areaName' => $validate['areaName'],
            'precinctName' => $validate['precinctName'],
            'locationName' => $validate['locationName'],
            'tariffName' => $validate['tariffName'],
            'controlledSpaces' => $validate['controlledSpaces'],
            'latitude' => $validate['latitude'] ?? null, // Fix here
            'longitude' => $validate['longitude'] ?? null, // Fix here
            'pbpZoneName' => $validate['pbpZoneName'] ?? null,
            'pbpLocationName' => $validate['pbpLocationName'] ?? null,
            'coinsTinSize' => $validate['coinsTinSize'],
            'notesTinSize' => $validate['notesTinSize'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Successfully Created Device in Databases',
            'data' => $device,
        ]);
    }
}
