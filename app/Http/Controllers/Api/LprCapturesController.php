<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LprCaptures;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class LprCapturesController extends Controller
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

        // Accept empty request (Heartbeat/Ping)
        if ($request->isMethod('post') && empty($request->all())) {
            return response()->json(['message' => 'Heartbeat received'], 200);
        }

        // Validate request
        $validate = $request->validate([
            'captures' => 'required|array',
            'captures.*.captureId' => 'required|unique:lpr_captures,captureId',
            'captures.*.direction' => 'required|in:Entry,Exit,Unknown',
            'captures.*.active' => 'required|boolean',
            'captures.*.entryMachineId' => 'nullable|string',
            'captures.*.entryTime' => 'nullable|date',
            'captures.*.entryCameraName' => 'nullable|string',
            'captures.*.exitMachineId' => 'nullable|string',
            'captures.*.exitTime' => 'nullable|date',
            'captures.*.exitCameraName' => 'nullable|string',
            'captures.*.tariffType' => 'nullable|string',
            'captures.*.customData' => 'nullable|string',
        ]);

        $createdCaptures = [];

        foreach ($validate['captures'] as $captureData) {
            // Convert date fields to MySQL DATETIME format
            foreach (['entryTime', 'exitTime'] as $dateField) {
                if (!empty($captureData[$dateField])) {
                    $captureData[$dateField] = Carbon::parse($captureData[$dateField])->format('Y-m-d H:i:s');
                }
            }

            $createdCaptures[] = LprCaptures::create($captureData);
        }

        // return response()->json(
        //     [
        //         'success' => true,
        //         'message' => 'Successfully created LPR Captures in the database',
        //         'data' => $createdCaptures,
        //     ],
        //     200,
        // );

        return response()->json(
            null,
            200,
        );
    }

    public function show($id, Request $request)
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

        return response()->json(
            [
                'success' => true,
                'data' => LprCaptures::findOrFail($id),
            ],
            200,
        );
    }

    public function update(Request $request, $id)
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

        $lpr = LprCaptures::find($id);

        if ($lpr) {
            $lpr->update($request->all());

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Successfully Updated LPR Capture Data',
                    'data' => $lpr,
                ],
                200,
            );
        }

        return response()->json(
            [
                'success' => false,
                'message' => 'Data Not Exist',
            ],
            404,
        );
    }

    public function destroy($id, Request $request)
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

        $lpr = LprCaptures::find($id);

        if ($lpr) {
            $lpr->destroy($id);

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Successfully Deleted LPR Capture Data',
                ],
                200,
            );
        }

        return response()->json(
            [
                'success' => false,
                'message' => 'Data Not Exist',
            ],
            404,
        );
    }
}
