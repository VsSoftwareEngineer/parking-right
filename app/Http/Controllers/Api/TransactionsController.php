<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TransactionsController extends Controller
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

        // Fetch the list of parking rights
        $list = Transaction::all();

        // Transform the collection into an array
        $data = $list->map(function ($transOriken) {
            return [
                'transactionId' => $transOriken->transactionId,
                'machineId' => $transOriken->machineId,
                'mop' => $transOriken->mop,
                'txnType' => $transOriken->txnType,
                'approval' => $transOriken->approval,
                'txnId' => $transOriken->txnId,
                'amount' => $transOriken->amount,
                'txnTime' => $transOriken->txnTime,
                'txnExpiry' => $transOriken->ttxnExpiry,
                'plate' => $transOriken->plate,
                'cardType' => $transOriken->cardType,
                'cardNumber' => $transOriken->cardNumber,
                'authCode' => $transOriken->authCode,
                'DpsTxnRef' => $transOriken->DpsTxnRef,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'All Transactions Data Received',
            'data' => $data,
        ]);
    }

    public function store(Request $request)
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

        // Handle empty requests as heartbeats
        if ($request->getContent() === '') {
            return response()->json(['message' => 'Heartbeat received'], 200);
        }

        // Validate request
        $validate = $request->validate([
            'id' => 'required|integer',
            'machineId' => 'required|string',
            'mop' => 'required|string|in:Unknown,Cash,Phone,Credit Card',
            'txnType' => 'required|string|in:Auth,Sale,Reversal',
            'approval' => 'required|string|in:Approved,Declined',
            'txnId' => 'required|integer',
            'amount' => 'required|numeric|min:0',
            'txnTime' => 'required|date',
            'txnExpiry' => 'required|date',
            'plate' => 'nullable|string',
            'cardType' => 'nullable|string',
            'cardNumber' => 'nullable|string',
            'authCode' => 'nullable|string',
            'DpsTxnRef' => 'nullable|string',
        ]);

        // Only store approved sales
        if ($validate['txnType'] === 'Sale' && $validate['approval'] === 'Approved') {
            // Generate a UUID for parking_id
            $transactionId = (string) Str::uuid();

            $trans = Transaction::create([
                'transactionId' => $transactionId,
                'machineId' => $validate['machineId'],
                'mop' => $validate['mop'],
                'txnType' => $validate['txnType'],
                'approval' => $validate['approval'],
                'txnId' => $validate['txnId'],
                'amount' => $validate['amount'],
                'txnTime' => $validate['txnTime'],
                'txnExpiry' => $validate['txnExpiry'],
                'plate' => $validate['plate'] ?? null,
                'cardType' => $validate['cardType'] ?? null,
                'cardNumber' => $validate['cardNumber'] ?? null, // Fix here
                'authCode' => $validate['authCode'] ?? null, // Fix here
                'DpsTxnRef' => $validate['DpsTxnRef'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully Created Transaction in Databases',
                'data' => $trans,
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Transaction ignored',
        ], 200);
    }
}
