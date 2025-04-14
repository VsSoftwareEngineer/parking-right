<?php

namespace App\Livewire\TrafficManagement;

use App\Models\TrafficManagement;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Archived extends Component
{
    use WithPagination;

    public $datasApp = [];
    public $parkings = [];
    public $data_users = [];
    public $transactions = [];
    public $datas;

    public $parkingCountThisWeek = 0;
    public $parkingCountThisMonth = 0;
    public $parkingCountThisYear = 0;
    public $parkingCount = 0;
    public $appCount = 0;

    public function mount()
    {
        $this->appCount = count(TrafficManagement::where('terminal', 'CCP App')->get());
        $this->parkingCount = count(TrafficManagement::all());
        $this->migrateData();
    }

    public function getApiData($endpoint)
    {
        $baseUrl = rtrim(BASE_URL, '/');
        $url = $baseUrl . $endpoint;

        // dd($url);

        try {
            $data = file_get_contents($url);
            return json_decode($data, true);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function migrateData()
    {
        $this->parkings = $this->getApiData('/parking/public');
        $this->data_users = $this->getApiData('/auth/users');
        $this->transactions = $this->getApiData('/transaction/allTransactionWallet');

        $userMap = [];
        foreach ($this->data_users as $user) {
            $userMap[$user['id']] = $user;
        }

        $transactionMap = [];
        foreach ($this->transactions as $transaction) {
            $transactionMap[$transaction['id']] = $transaction;
        }

        foreach ($this->parkings as $parking) {
            // dd($this->parkings);
            $userId = $parking['userId'];
            $walletId = $parking['walletTransactionId'];

            $user = $userMap[$userId] ?? null;
            $transaction = $transactionMap[$walletId] ?? null;

            $startDate = (new DateTime($parking['createdAt']))->format('d-m-Y');
            $startTime = (new DateTime($parking['createdAt']))->format('h:i:s A');
            $endDate = (new DateTime($parking['expiredAt']))->format('d-m-Y');
            $endTime = (new DateTime($parking['expiredAt']))->format('h:i:s A');
            $creationDate = (new DateTime($transaction['createdAt'] ?? 'now'))->format('d-m-Y');
            $creationTime = (new DateTime($transaction['createdAt'] ?? 'now'))->format('h:i:s A');

            $this->datasApp[] = [
                'parking_id' => $parking['id'],
                'plate_number' => $parking['plateNumber'],
                'start_date' => $startDate,
                'start_time' => $startTime,
                'end_date' => $endDate,
                'end_time' => $endTime,
                'paid_amount' => $transaction['amount'] ?? null,
                'creation_date' => $creationDate,
                'creation_time' => $creationTime,
                'pbt' => $parking['location'] . ' - ' . $parking['pbt'],
                'area' => $parking['area'],
                'state' => $parking['state'],
                'terminal' => 'CCP App',
                'transaction_no' => $parking['noReceipt'],
            ];
        }

        $this->transferDataToDatabase();
    }

    private function transferDataToDatabase()
    {
        // Step 1: Fetch all unique parking IDs from the database
        $existingParkingIds = TrafficManagement::pluck('parking_id')->toArray();

        // Step 2: Filter out records that already exist in the database
        $newData = array_filter($this->datasApp, function ($data) use ($existingParkingIds) {
            return !in_array((string)$data['parking_id'], $existingParkingIds); // Ensure type match for IDs
        });

        // Step 3: Insert new records with timestamps if there are any
        if (!empty($newData)) {
            $timestamp = now();
            $newDataWithTimestamps = array_map(function ($data) use ($timestamp) {
                $data['created_at'] = $timestamp;
                $data['updated_at'] = $timestamp;
                return $data;
            }, $newData);

            // Insert the filtered data into the database
            TrafficManagement::insert($newDataWithTimestamps);

            // Count newly inserted records
            $this->parkingCountThisWeek = count($newDataWithTimestamps);
            $this->parkingCountThisMonth = count($newDataWithTimestamps);
            $this->parkingCountThisYear = count($newDataWithTimestamps);
        } else {
            $this->parkingCountThisWeek = 0;
            $this->parkingCountThisMonth = 0;
            $this->parkingCountThisYear = 0;
        }

        // Step 4: Refresh the dataset with distinct records from the database
        $this->datas = TrafficManagement::distinct()
            ->whereDate(DB::raw("STR_TO_DATE(creation_date, '%d-%m-%Y')"), '<', Carbon::today())
            ->orderBy(DB::raw("STR_TO_DATE(creation_date, '%d-%m-%Y')"), 'asc')
            ->get();

        // Step 5: Calculate parkingCount based on today's date and time
        $this->parkingCountThisWeek = TrafficManagement::whereBetween(
            DB::raw("STR_TO_DATE(creation_date, '%d-%m-%Y')"),
            [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]
        )->count();

        $this->parkingCountThisMonth = TrafficManagement::whereBetween(
            DB::raw("STR_TO_DATE(creation_date, '%d-%m-%Y')"),
            [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]
        )->count();

        $this->parkingCountThisYear = TrafficManagement::whereBetween(
            DB::raw("STR_TO_DATE(creation_date, '%d-%m-%Y')"),
            [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()]
        )->count();
    }

    public function render()
    {

        // dd($this->datas);
        return view('livewire.traffic-management.archived');
    }
}
