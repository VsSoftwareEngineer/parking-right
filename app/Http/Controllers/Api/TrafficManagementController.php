<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrafficManagement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TrafficManagementController extends Controller
{
    private const TOKEN_EXPIRATION = 43200; // Token validity in minutes (30 days = 30 * 24 * 60)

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
        $list = TrafficManagement::all();

        // Transform the collection into an array
        $data = $list->map(function ($trafficManagement) {
            return [
                'id' => $trafficManagement->id,
                'parking_id' => $trafficManagement->parking_id,
                'plate_number' => $trafficManagement->plate_number,
                'start_date' => $trafficManagement->start_date,
                'start_time' => $trafficManagement->start_time,
                'end_date' => $trafficManagement->end_date,
                'end_time' => $trafficManagement->end_time,
                'paid_amount' => $trafficManagement->paid_amount,
                'creation_date' => $trafficManagement->creation_date,
                'creation_time' => $trafficManagement->creation_time,
                'zone' => $trafficManagement->zone,
                'terminal' => $trafficManagement->terminal,
                'transaction_no' => $trafficManagement->transaction_no,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'All Parking Data Received',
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

        $validate = $request->validate([
            'plate_number' => 'required|string|max:255',
            'start_date' => 'required|date_format:d-m-Y',
            'start_time' => 'required|date_format:h:i:s A',
            'end_date' => 'required|date_format:d-m-Y',
            'end_time' => 'required|date_format:h:i:s A',
            'paid_amount' => 'required',
            'creation_date' => 'required|date_format:d-m-Y',
            'creation_time' => 'required|date_format:h:i:s A',
            'zone' => 'required|numeric|max:255',
            'area' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'terminal' => 'required|string|max:255',
            'transaction_no' => 'required|string|max:255',
        ]);

        // Generate a UUID for parking_id
        $parkingId = (string) Str::uuid();

        if ($validate['zone'] == 1) {
            $zone = 'Pahang - PBT Kuantan';
        } else if ($validate['zone'] == 2) {
            $zone = 'Terengganu - PBT Kuala Terengganu';
        } else if ($validate['zone'] == 3) {
            $zone = 'Kelantan - PBT Machang';
        } else {
            $zone = 'Unknown';
        }

        $parking = TrafficManagement::create([
            'parking_id' => $parkingId,
            'plate_number' => $validate['plate_number'],
            'start_date' => $validate['start_date'],
            'start_time' => $validate['start_time'],
            'end_date' => $validate['end_date'],
            'end_time' => $validate['end_time'],
            'paid_amount' => $validate['paid_amount'],
            'creation_date' => $validate['creation_date'],
            'creation_time' => $validate['creation_time'],
            'pbt' => $zone,
            'area' => $validate['area'],
            'state' => $validate['state'],
            'terminal' => $validate['terminal'],
            'transaction_no' => $validate['transaction_no'],
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Successfully Created Parking',
            'data' => $parking,
        ]);
    }

    public function generateToken()
    {
        // Generate a random token
        $token = bin2hex(random_bytes(16));
        Cache::put($token, true, self::TOKEN_EXPIRATION);

        return response()->json([
            'success' => true,
            'message' => 'Token generated successfully.',
            'token' => $token,
            'expires_in' => self::TOKEN_EXPIRATION / 1440 . ' days', // Convert minutes to days
        ]);
    }

    public function verifyByPlateNumber(Request $request)
    {
        // Check Authorization header
        $authorizationHeader = $request->header('Authorization');
        if (!$authorizationHeader || !str_starts_with($authorizationHeader, 'Bearer ')) {
            return response()->json([
                'success' => false,
                'message' => 'Authorization header missing or invalid. Please provide a valid Bearer token.',
            ], 401);
        }

        $token = substr($authorizationHeader, 7);
        if (!Cache::has($token)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired token. Please generate a new token.',
            ], 401);
        }

        $request->validate([
            'plate_number' => 'required|string',
        ]);

        $plateNumber = strtoupper($request->input('plate_number'));
        $today = Carbon::today()->startOfDay();
        $now = Carbon::now();

        // Helper function to parse date formats
        $parseDate = function ($dateStr) {
            foreach (['d-m-Y', 'Y-m-d'] as $format) {
                try {
                    return Carbon::createFromFormat($format, $dateStr);
                } catch (\Exception $e) {
                    continue;
                }
            }
            return null;
        };

        // Query local database
        $all = TrafficManagement::where('plate_number', $plateNumber)->get();

        $filtered = $all->filter(function ($row) use ($today, $now, $parseDate) {
            $terminal = $row->terminal ?? '';
            $startDate = $parseDate($row->start_date)?->startOfDay();
            $endDate = $parseDate($row->end_date)?->endOfDay();
            $creationDate = $parseDate($row->creation_date)?->startOfDay();

            if (!$startDate || !$endDate || !$creationDate) {
                Log::info('❌ Failed to parse one or more dates in row:', (array) $row);
                return false;
            }

            $endDateTime = Carbon::parse($row->end_date . ' ' . $row->end_time);
            if ($endDateTime->isPast()) {
                return false;
            }

            if (stripos($terminal, 'PASS') !== false) {
                $isInRange = $today->greaterThanOrEqualTo($startDate) && $today->lessThanOrEqualTo($endDate);
                Log::info('📆 Comparing explicit date range:', [
                    'plate' => $row->plate_number,
                    'terminal' => $terminal,
                    'start_date' => $startDate->toDateTimeString(),
                    'end_date' => $endDate->toDateTimeString(),
                    'today' => $today->toDateTimeString(),
                    'matched' => $isInRange,
                ]);
                return $isInRange;
            } else {
                return $startDate->isSameDay($today) || $creationDate->isSameDay($today);
            }
        });

        if (!$filtered->isEmpty()) {
            // If found in local DB, return local result
            $data = $filtered->values()->map(function ($trafficManagement) {
                return [
                    'id' => $trafficManagement->id,
                    'parking_id' => $trafficManagement->parking_id,
                    'plate_number' => $trafficManagement->plate_number,
                    'start_date' => $trafficManagement->start_date,
                    'start_time' => $trafficManagement->start_time,
                    'end_date' => $trafficManagement->end_date,
                    'end_time' => $trafficManagement->end_time,
                    'paid_amount' => $trafficManagement->paid_amount,
                    'creation_date' => $trafficManagement->creation_date,
                    'creation_time' => $trafficManagement->creation_time,
                    'zone' => $trafficManagement->zone,
                    'terminal' => $trafficManagement->terminal,
                    'transaction_no' => $trafficManagement->transaction_no,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Filtered Parking Data Retrieved from local database',
                'data' => $data,
            ]);
        }

        // If not found locally, call external API
        try {
            $body = [
                'OfficerID' => '9999',
                'DeviceID' => 'KN001',
                'plate_number' => $plateNumber,
            ];

            $response = Http::post('http://220.158.208.216:3030/verify-vehicle', $body);

            if ($response->successful()) {
                $responseData = $response->json();

                return response()->json([
                    'data' => $responseData['externalResults']['altAPI'] ?? null,
                ], 200);
            } else {
                Log::error('External API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to retrieve data from external API.',
                ], $response->status());
            }
        } catch (\Exception $e) {
            Log::error('External API exception', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while contacting external service.',
            ], 500);
        }
    }
}
