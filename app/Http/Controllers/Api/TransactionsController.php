<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TransactionsController extends Controller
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
