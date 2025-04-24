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
        // Convert Excel serial date and time
        $remotecallDate = Carbon::createFromDate(1899, 12, 30)->addDays($row['remotecalldate']);
        $remotecallTime = Carbon::createFromTime(0, 0, 0)->addSeconds($row['remotecalltime'] * 86400);
        $createdAt = $remotecallDate->copy()->setTimeFrom($remotecallTime)->format('Y-m-d H:i:s');

        $startDate = Carbon::createFromDate(1899, 12, 30)->addDays($row['startdate'])->format('d-m-Y');
        $endDate = Carbon::createFromDate(1899, 12, 30)->addDays($row['enddate'])->format('d-m-Y');
        $creationDate = Carbon::createFromDate(1899, 12, 30)->addDays($row['creationdate'])->format('d-m-Y');

        $startTime = Carbon::createFromTime(0, 0, 0)->addSeconds($row['starttime'] * 86400)->format('H:i:s');
        $endTime = Carbon::createFromTime(0, 0, 0)->addSeconds($row['endtime'] * 86400)->format('H:i:s');
        $creationTime = Carbon::createFromTime(0, 0, 0)->addSeconds($row['creationtime'] * 86400)->format('H:i:s');

        // Zone naming
        $zoneMap = [
            'KUANTAN' => 'KUANTAN - PBT Kuantan',
            'MACHANG' => 'MACHANG - PBT Machang',
            'KUALA TERENGGANU' => 'KUALA TERENGGANU - PBT Kuala Terengganu',
        ];
        $zone = $zoneMap[$row['name']] ?? $row['name'];

        // Check if transaction number already exists
        if (isset($row['transactionno'])) {
            $existing = TrafficManagement::where('transaction_no', $row['transactionno'])->first();

            if ($existing) {
                $existing->update([
                    'plate_number'     => $row['plate'],
                    'start_date'       => $startDate,
                    'start_time'       => $startTime,
                    'end_date'         => $endDate,
                    'end_time'         => $endTime,
                    'paid_amount'      => $row['amount'] ?? $existing->paid_amount,
                    'creation_date'    => $creationDate,
                    'creation_time'    => $creationTime,
                    'pbt'              => $zone,
                    'terminal'         => $row['terminalno'],
                    'updated_at'       => $createdAt,
                ]);

                // Skip insert, since we're updating
                return null;
            }
        }

        // Generate a unique parking_id
        $parkingId = $this->generateUniqueParkingId();

        return new TrafficManagement([
            'parking_id'       => $parkingId,
            'plate_number'     => $row['plate'],
            'start_date'       => $startDate,
            'start_time'       => $startTime,
            'end_date'         => $endDate,
            'end_time'         => $endTime,
            'paid_amount'      => $row['amount'] ?? 0,
            'creation_date'    => $creationDate,
            'creation_time'    => $creationTime,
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
