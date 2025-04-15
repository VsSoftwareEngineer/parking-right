<?php

namespace App\Livewire\TrafficManagement;

use App\Models\TrafficManagement;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Date;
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

    // // Query
    // public $title_column;
    // public $operation;
    // public $search_input;
    // protected $listeners = ['query']; // Ensure this is declared at the top

    public function mount()
    {
        $this->appCount = count(TrafficManagement::where('terminal', 'CCP App')->get());
        $this->parkingCount = count(TrafficManagement::all());
        $this->migrateData();
    }

    // public $searchFilters = [
    //     ['column' => '', 'operation' => '', 'value' => '']
    // ];

    // public function addSearch()
    // {
    //     $this->searchFilters[] = ['column' => '', 'operation' => '=', 'value' => ''];
    // }

    // public function removeSearch($index)
    // {
    //     if (count($this->searchFilters) > 1) {
    //         unset($this->searchFilters[$index]);
    //         $this->searchFilters = array_values($this->searchFilters); // Re-index array
    //     }
    // }

    // public function executeSearch()
    // {
    //     $query = TrafficManagement::query();

    //     // Map frontend filter names to actual database column names
    //     $columnMapping = [
    //         'Start Date' => 'start_date',
    //         'End Date' => 'end_date',
    //         'Creation Date' => 'creation_date',
    //         'Server Call Date' => 'created_at',
    //     ];

    //     foreach ($this->searchFilters as $filter) {
    //         if (empty($filter['column']) || empty($filter['operation'])) {
    //             continue;
    //         }

    //         // Get the actual column name from the mapping
    //         $column = $columnMapping[$filter['column']] ?? $filter['column'];
    //         $operation = $filter['operation'];
    //         $value = $filter['value'] ?? null;

    //         // Handle date filtering (dates stored as STRING in database)
    //         if (array_key_exists($filter['column'], $columnMapping)) {
    //             if ($operation === 'today') {
    //                 $query->whereRaw("STR_TO_DATE($column, '%d-%m-%Y') = ?", [Carbon::today()->format('Y-m-d')]);
    //             } elseif ($operation === 'this_week') {
    //                 $query->whereBetween(
    //                     DB::raw("STR_TO_DATE($column, '%d-%m-%Y')"),
    //                     [Carbon::now()->startOfWeek()->format('Y-m-d'), Carbon::now()->endOfWeek()->format('Y-m-d')]
    //                 );
    //             } elseif ($operation === 'this_month') {
    //                 $query->whereBetween(
    //                     DB::raw("STR_TO_DATE($column, '%d-%m-%Y')"),
    //                     [Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d')]
    //                 );
    //             } else {
    //                 if (!empty($value)) {
    //                     $convertedValue = Carbon::createFromFormat('d-m-Y', $value)->format('Y-m-d');
    //                 }

    //                 switch ($operation) {
    //                     case '=':
    //                         $query->whereRaw("STR_TO_DATE($column, '%d-%m-%Y') = ?", [$convertedValue]);
    //                         break;
    //                     case '!=':
    //                         $query->whereRaw("STR_TO_DATE($column, '%d-%m-%Y') != ?", [$convertedValue]);
    //                         break;
    //                     case '>':
    //                         $query->whereRaw("STR_TO_DATE($column, '%d-%m-%Y') > ?", [$convertedValue]);
    //                         break;
    //                     case '<':
    //                         $query->whereRaw("STR_TO_DATE($column, '%d-%m-%Y') < ?", [$convertedValue]);
    //                         break;
    //                     case '>=':
    //                         $query->whereRaw("STR_TO_DATE($column, '%d-%m-%Y') >= ?", [$convertedValue]);
    //                         break;
    //                     case '<=':
    //                         $query->whereRaw("STR_TO_DATE($column, '%d-%m-%Y') <= ?", [$convertedValue]);
    //                         break;
    //                 }
    //             }
    //         } else {
    //             // Apply normal filters for non-date columns
    //             if ($operation === '= null') {
    //                 $query->whereNull($column);
    //             } elseif ($operation === '!= null') {
    //                 $query->whereNotNull($column);
    //             } elseif ($operation === 'like' || $operation === 'not like') {
    //                 $query->where($column, $operation, "%$value%");
    //             } else {
    //                 $query->where($column, $operation, $value);
    //             }
    //         }
    //     }

    //     // Store results in Livewire component
    //     $this->datas = $query->get();
    // }

    // public function query()
    // {
    //     $this->executeSearch();
    // }

    // public function updateOperations($index)
    // {
    //     if (!isset($this->searchFilters[$index]['column'])) {
    //         return;
    //     }

    //     $column = $this->searchFilters[$index]['column'];

    //     // Define available operations with labels
    //     $operations = match ($column) {
    //         'Plate' => [
    //             ['value' => '=', 'label' => 'IS'],
    //             ['value' => '!=', 'label' => 'IS NOT'],
    //             ['value' => 'like', 'label' => 'CONTAINS'],
    //             ['value' => 'not like', 'label' => 'DOES NOT CONTAIN'],
    //             ['value' => '= null', 'label' => 'IS NULL'],
    //             ['value' => '!= null', 'label' => 'IS NOT NULL'],
    //         ],
    //         'Start Date', 'End Date', 'Creation Date', 'Server Call Date' => [
    //             ['value' => '=', 'label' => 'IS'],
    //             ['value' => '!=', 'label' => 'IS NOT'],
    //             ['value' => '<=', 'label' => '<='],
    //             ['value' => '>=', 'label' => '>='],
    //             ['value' => '>', 'label' => 'GREATER THAN'],
    //             ['value' => '<', 'label' => 'LESS THAN'],
    //             ['value' => 'today', 'label' => 'TODAY'],
    //             ['value' => 'this_week', 'label' => 'THIS WEEK'],
    //             ['value' => 'this_month', 'label' => 'THIS MONTH'],
    //         ],
    //         'Paid' => [
    //             ['value' => '=', 'label' => 'EQUAL TO'],
    //             ['value' => '!=', 'label' => 'NOT EQUAL TO'],
    //             ['value' => '>', 'label' => 'GREATER THAN'],
    //             ['value' => '<', 'label' => 'LESS THAN'],
    //         ],
    //         default => [
    //             ['value' => '=', 'label' => 'IS'],
    //             ['value' => '!=', 'label' => 'IS NOT'],
    //             ['value' => 'like', 'label' => 'CONTAINS'],
    //             ['value' => 'not like', 'label' => 'DOES NOT CONTAIN'],
    //         ]
    //     };

    //     // Assign available operations to the selected column
    //     $this->searchFilters[$index]['available_operations'] = $operations;

    //     // Reset the selected operation to avoid keeping the old value
    //     $this->searchFilters[$index]['operation'] = '';
    // }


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
            return !in_array((string)$data['parking_id'], $existingParkingIds); // Ensure type match
        });

        // Step 3: Insert new records with timestamps if there are any
        if (!empty($newData)) {
            $timestamp = now();
            $newDataWithTimestamps = array_map(function ($data) use ($timestamp) {
                $data['created_at'] = $timestamp;
                $data['updated_at'] = $timestamp;
                return $data;
            }, $newData);

            TrafficManagement::insert($newDataWithTimestamps);

            $this->parkingCountToday = count($newDataWithTimestamps);
        } else {
            $this->parkingCountToday = 0;
        }

        // Step 4: Refresh the dataset from the database
        $this->datas = TrafficManagement::distinct()
            ->whereDate(DB::raw("STR_TO_DATE(creation_date, '%d-%m-%Y')"), Carbon::today())
            ->orderBy(DB::raw("STR_TO_DATE(creation_date, '%d-%m-%Y')"), 'desc')
            ->get();

        // Step 5: Calculate parkingCountToday using safe Carbon parsing
        $currentDateTime = now();
        $this->parkingCountToday = $this->datas->filter(function ($data) use ($currentDateTime) {
            // Skip if any value is missing
            if (empty($data->start_date) || empty($data->start_time) || empty($data->end_date) || empty($data->end_time)) {
                return false;
            }

            try {
                $startDateTime = Carbon::createFromFormat('d-m-Y h:i:s A', $data->start_date . ' ' . $data->start_time);
                $endDateTime = Carbon::createFromFormat('d-m-Y h:i:s A', $data->end_date . ' ' . $data->end_time);
            } catch (\Exception $e) {
                // Optional: Log problematic entries for debugging
                logger()->error('Carbon parse failed', [
                    'start_date' => $data->start_date,
                    'start_time' => $data->start_time,
                    'end_date' => $data->end_date,
                    'end_time' => $data->end_time,
                    'message' => $e->getMessage(),
                ]);
                return false;
            }

            return $startDateTime <= $currentDateTime && $endDateTime >= $currentDateTime;
        })->count();
    }


    public function render()
    {
        return view('livewire.traffic-management.current');
    }
}
