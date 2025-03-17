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
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Authorization header missing or invalid. Please provide valid Basic Authentication credentials.',
                ],
                401,
            );
        }

        // Extract and decode credentials from Basic Auth
        $encodedCredentials = substr($authorizationHeader, 6);
        $decodedCredentials = base64_decode($encodedCredentials);

        if (!$decodedCredentials || !str_contains($decodedCredentials, ':')) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Invalid Basic Authentication format. Use email:password.',
                ],
                401,
            );
        }

        // Split into email and password
        [$email, $password] = explode(':', $decodedCredentials, 2);

        // Fetch user from database
        $user = User::where('email', $email)->first();

        // Validate email and password
        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Invalid email or password.',
                ],
                401,
            );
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

        return response()->json(
            [
                'success' => true,
                'message' => 'All Devices Data Received',
                'data' => $data,
            ],
            200,
        );
    }

    public function deviceStore(Request $request)
    {
        // Check for Authorization header
        $authorizationHeader = $request->header('Authorization');
        if (!$authorizationHeader || !str_starts_with($authorizationHeader, 'Basic ')) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Authorization header missing or invalid. Please provide valid Basic Authentication credentials.',
                ],
                401,
            );
        }

        // Extract and decode credentials from Basic Auth
        $encodedCredentials = substr($authorizationHeader, 6);
        $decodedCredentials = base64_decode($encodedCredentials);

        if (!$decodedCredentials || !str_contains($decodedCredentials, ':')) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Invalid Basic Authentication format. Use email:password.',
                ],
                401,
            );
        }

        // Split into email and password
        [$email, $password] = explode(':', $decodedCredentials, 2);

        // Fetch user from database
        $user = User::where('email', $email)->first();

        // Validate email and password
        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Invalid email or password.',
                ],
                401,
            );
        }

        $validate = $request->validate([
            'devices' => 'required|array',
            'devices.*.active' => 'nullable|string|max:255',
            'devices.*.machineId' => 'required|string|max:32',
            'devices.*.serialNumber' => 'required|string|max:32',
            'devices.*.description' => 'nullable|string|max:255',
            'devices.*.model' => 'required|string|max:32',
            'devices.*.areaName' => 'required|string|max:50',
            'devices.*.precinctName' => 'required|string|max:50',
            'devices.*.locationName' => 'required|string|max:50',
            'devices.*.tariffName' => 'required|string|max:50',
            'devices.*.controlledSpaces' => 'required|integer',
            'devices.*.latitude' => 'nullable|numeric',
            'devices.*.longitude' => 'nullable|numeric',
            'devices.*.pbpZoneName' => 'nullable|string|max:50',
            'devices.*.pbpLocationName' => 'nullable|string|max:50',
            'devices.*.coinsTinSize' => 'required|numeric',
            'devices.*.notesTinSize' => 'nullable|numeric',
        ]);

        $createdDevices = [];

        foreach ($validate['devices'] as $deviceData) {
            $deviceId = (string) Str::uuid();
            $deviceData['deviceId'] = $deviceId;
            $createdDevices[] = Device::create($deviceData);
        }

        // return response()->json(
        //     [
        //         'success' => true,
        //         'message' => 'Successfully created devices in the database',
        //         'data' => $createdDevices,
        //     ],
        //     200,
        // );

        return response()->json(
            null,
            200,
        );
    }
}
