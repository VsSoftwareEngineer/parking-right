<?php

namespace App\Livewire\TrafficManagement;

use App\Models\TrafficManagement;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Current extends Component
{
    use WithPagination;

    public $datasApp = [];
    public $parkings = [];
    public $data_users = [];
    public $transactions = [];
    public $datas;

    public $parkingCountToday = 0;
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
        $existingParkingIds = TrafficManagement::pluck('parking_id')->toArray();

        $newData = array_filter($this->datasApp, function ($data) use ($existingParkingIds) {
            return !in_array((string)$data['parking_id'], $existingParkingIds);
        });

        if (!empty($newData)) {
            $timestamp = now();
            $newDataWithTimestamps = array_map(function ($data) use ($timestamp) {
                $data['created_at'] = $timestamp;
                $data['updated_at'] = $timestamp;
                return $data;
            }, $newData);

            TrafficManagement::insert($newDataWithTimestamps);
        }

        // Refresh all data for today
        $this->datas = TrafficManagement::distinct()
            ->whereDate(DB::raw("STR_TO_DATE(start_date, '%d-%m-%Y')"), Carbon::today())
            ->orderBy(DB::raw("STR_TO_DATE(start_date, '%d-%m-%Y')"), 'desc')
            ->get();

        // Count only today's entries
        $this->parkingCountToday = $this->datas->filter(function ($data) {
            if (empty($data->start_date)) {
                return false;
            }

            try {
                $startDate = Carbon::createFromFormat('d-m-Y', $data->start_date)->startOfDay();
                $today = Carbon::today();
                return $startDate->equalTo($today);
            } catch (\Exception $e) {
                logger()->error('Carbon parse failed for start_date', [
                    'start_date' => $data->start_date,
                    'message' => $e->getMessage(),
                ]);
                return false;
            }
        })->count();
    }

    public function render()
    {
        return view('livewire.traffic-management.current');
    }
}
