<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParkmanTickets;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class ParkmanTicketsController extends Controller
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
        $list = ParkmanTickets::all();

        return response()->json([
            'success' => true,
            'message' => 'All Parkman Tickets Data Received',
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

        // Validate request directly as an array of tickets
        $validate = $request->validate([
            '*.ticketId' => 'required|string|unique:parkman_tickets,ticketId',
            '*.generationMethod' => 'required|string',
            '*.machineId' => 'nullable|string',
            '*.received' => 'nullable|date',
            '*.dateVisited' => 'nullable|date',
            '*.closedTicket' => 'nullable|date',
            '*.ezicomStatus_change' => 'nullable|date',
            '*.travelTime' => 'nullable|integer',
            '*.travelDistance' => 'nullable|integer',
            '*.technician' => 'nullable|string',
            '*.amountCoinsFound' => 'nullable|numeric',
            '*.auditAmountIfReset' => 'nullable|numeric',
            '*.partsUsed' => 'nullable|string',
            '*.faultsFound' => 'nullable|string',
            '*.actionsTaken' => 'nullable|string',
            '*.ticketStatus' => 'required|string',
            '*.labourHours' => 'nullable|integer',
        ]);

        $createdTickets = [];

        foreach ($validate as $ticketData) {
            // Convert date fields to MySQL DATETIME format
            foreach (['received', 'dateVisited', 'closedTicket', 'ezicomStatus_change'] as $dateField) {
                if (!empty($ticketData[$dateField])) {
                    $ticketData[$dateField] = Carbon::parse($ticketData[$dateField])->format('Y-m-d H:i:s');
                }
            }

            $createdTickets[] = ParkmanTickets::create($ticketData);
        }

        // return response()->json(
        //     [
        //         'success' => true,
        //         'message' => 'Successfully created Parkman tickets in the database',
        //         'data' => $createdTickets,
        //     ],
        //     200,
        // );

        return response()->json(null, 200);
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
                'data' => ParkmanTickets::findOrFail($id),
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

        $parkman = ParkmanTickets::find($id);

        if ($parkman) {
            $parkman->update($request->all());

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Successfully Updated Parkman Ticket Data',
                    'data' => $parkman,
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

        $parkman = ParkmanTickets::find($id);

        if ($parkman) {
            $parkman->destroy($id);

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Successfully Deleted Parkman Ticket Data',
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