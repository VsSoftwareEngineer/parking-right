<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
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

        return response()->json(
            [
                'success' => true,
                'message' => 'All Transactions Data Received',
                'data' => $data,
            ],
            200,
        );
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

        // Handle empty requests as heartbeats
        if ($request->getContent() === '') {
            return response()->json(['message' => 'Heartbeat received'], 200);
        }

        // Validate request
        $validate = $request->validate([
            'transactions' => 'required|array',
            'transactions.*.machineId' => 'required|string',
            'transactions.*.mop' => 'required|string|in:Unknown,Cash,Phone,Credit Card',
            'transactions.*.txnType' => 'required|string|in:Auth,Sale,Reversal',
            'transactions.*.approval' => 'required|string|in:Approved,Declined',
            'transactions.*.txnId' => 'required|integer',
            'transactions.*.amount' => 'required|numeric|min:0',
            'transactions.*.txnTime' => 'required|date',
            'transactions.*.txnExpiry' => 'required|date',
            'transactions.*.plate' => 'nullable|string',
            'transactions.*.cardType' => 'nullable|string',
            'transactions.*.cardNumber' => 'nullable|string',
            'transactions.*.authCode' => 'nullable|string',
            'transactions.*.DpsTxnRef' => 'nullable|string',
        ]);

        $createdTransactions = [];

        foreach ($validate['transactions'] as $transactionData) {
            // Only store approved sales
            if ($transactionData['txnType'] === 'Sale' && $transactionData['approval'] === 'Approved') {
                $transactionId = (string) Str::uuid();

                // Convert txnTime & txnExpiry to MySQL datetime format
                $transactionData['txnTime'] = Carbon::parse($transactionData['txnTime'])->format('Y-m-d H:i:s');
                $transactionData['txnExpiry'] = Carbon::parse($transactionData['txnExpiry'])->format('Y-m-d H:i:s');

                $transactionData['transactionId'] = $transactionId;
                $createdTransactions[] = Transaction::create($transactionData);
            }
        }

        if (empty($createdTransactions)) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'No transactions stored',
                ],
                200,
            );
        }

        // return response()->json(
        //     [
        //         'success' => true,
        //         'message' => 'Successfully created transactions in the database',
        //         'data' => $createdTransactions,
        //     ],
        //     200,
        // );

        return response()->json(
            null,
            200,
        );
    }
}
