<?php

namespace App\Imports;

use App\Models\TrafficManagement;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TrafficImport implements ToModel, WithHeadingRow
{
    private Collection $existingTransactions;

    public function __construct()
    {
        // Load all transaction numbers once into memory
        $this->existingTransactions = TrafficManagement::pluck('transaction_no');
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // dd($row);
        // Check if transaction number already exists
        if (isset($row['transactionno']) && $this->existingTransactions->contains($row['transactionno'])) {
            return null;
        }

        // Generate a unique parking_id
        $parkingId = $this->generateUniqueParkingId();

        // Correct format for 24-hour time and dashes
        $combinedDateTime = $row['remotecalldate'] . ' ' . $row['remotecalltime'];
        $createdAt = Carbon::createFromFormat('Y-m-d H:i:s', $combinedDateTime)->format('Y-m-d H:i:s');

        // Correct format for your dates
        $startDate = Carbon::createFromFormat('Y-m-d', $row['startdate'])->format('d-m-Y');
        $endDate = Carbon::createFromFormat('Y-m-d', $row['enddate'])->format('d-m-Y');
        $creationDate = Carbon::createFromFormat('Y-m-d', $row['creationdate'])->format('d-m-Y');


        if ($row['name'] == 'KUANTAN') {
            $zone = $row['name'] . ' - PBT Kuantan';
        } elseif ($row['name'] == 'MACHANG') {
            $zone = $row['name'] . ' - PBT Machang';
        } elseif ($row['name'] == 'KUALA TERENGGANU') {
            $zone = $row['name'] . ' - PBT Kuala Terengganu';
        } else {
            $zone = $row['name'];
        }

        return new TrafficManagement([
            'parking_id'       => $parkingId,
            'plate_number'     => $row['plate'],
            'start_date'       => $startDate,
            'start_time'       => $row['starttime'],
            'end_date'         => $endDate,
            'end_time'         => $row['endtime'],
            'paid_amount'      => $row['amount'],
            'creation_date'    => $creationDate,
            'creation_time'    => $row['creationtime'],
            'pbt'              => $zone,
            'area'             => 'No Area',
            'state'            => 'No State',
            'terminal'         => $row['terminalno'],
            'transaction_no'   => $row['transactionno'],
            'created_at'       => $createdAt,
            'updated_at'       => $createdAt,
        ]);
    }

    /**
     * Generate a unique parking_id (UUID format).
     *
     * @return string
     */
    private function generateUniqueParkingId()
    {
        do {
            $uuid = (string) Str::uuid();
        } while (DB::table('traffic_management')->where('parking_id', $uuid)->exists());

        return $uuid;
    }
}
