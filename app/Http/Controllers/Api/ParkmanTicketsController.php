<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParkmanTickets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ParkmanTicketsController extends Controller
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
            'ticketId' => 'required|string|unique:parkman_tickets,ticketId',
            'generationMethod' => 'required|string',
            'machineId' => 'nullable|string',
            'received' => 'nullable|date',
            'dateVisited' => 'nullable|date',
            'closedTicket' => 'nullable|date',
            'ezicomStatus_change' => 'nullable|date',
            'travelTime' => 'nullable|integer',
            'travelDistance' => 'nullable|integer',
            'technician' => 'nullable|string',
            'amountCoinsFound' => 'nullable|numeric',
            'auditAmountIfReset' => 'nullable|numeric',
            'partsUsed' => 'nullable|string',
            'faultsFound' => 'nullable|string',
            'actionsTaken' => 'nullable|string',
            'ticketStatus' => 'required|string',
            'labourHours' => 'nullable|integer',
        ]);

        $parkman = ParkmanTickets::create($validate);

        return response()->json([
            'success' => true,
            'message' => 'Successfully Created Parkman Ticket in Databases',
            'data' => $parkman,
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
            'data' => ParkmanTickets::findOrFail($id),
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

        $parkman = ParkmanTickets::find($id);

        if ($parkman) {
            $parkman->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Successfully Updated Parkman Ticket Data',
                'data' => $parkman,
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

        $parkman = ParkmanTickets::find($id);

        if ($parkman) {
            $parkman->destroy();

            return response()->json([
                'success' => true,
                'message' => 'Successfully Deleted Parkman Ticket Data',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Not Exist',
        ], 404);
    }
}
