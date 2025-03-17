<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Events;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class EventsController extends Controller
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
        $list = Events::all();

        return response()->json([
            'success' => true,
            'message' => 'All Events Data Received',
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
            'events' => 'required|array',
            'events.*.machineId' => 'required|string',
            'events.*.eventTime' => 'required|date',
            'events.*.eventType' => 'required|string',
            'events.*.eventLevel' => 'required|string',
            'events.*.eventId' => 'required|numeric',
            'events.*.eventName' => 'nullable|string',
            'events.*.eventDetails' => 'nullable|string',
        ]);

        $createdEvents = [];

        foreach ($validate['events'] as $eventData) {
            // Convert eventTime to MySQL DATETIME format
            $eventData['eventTime'] = Carbon::parse($eventData['eventTime'])->format('Y-m-d H:i:s');

            $createdEvents[] = Events::create($eventData);
        }

        // return response()->json(
        //     [
        //         'success' => true,
        //         'message' => 'Successfully created events in the database',
        //         'data' => $createdEvents,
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
                'data' => Events::findOrFail($id),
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

        $event = Events::find($id);

        if ($event) {
            $event->update($request->all());

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Successfully Updated Event Data',
                    'data' => $event,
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

        $event = Events::find($id);

        if ($event) {
            $event->destroy($id);

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Successfully Deleted Event Data',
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
