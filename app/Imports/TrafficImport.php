<?php

namespace App\Imports;

use App\Models\TrafficManagement;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TrafficImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // dd($row);
        // Check if transaction number already exists
        if (isset($row['transaction']) && TrafficManagement::where('transaction_no', $row['transaction'])->exists()) {
            return null; // Skip this row
        }

        // Generate a unique parking_id
        $parkingId = $this->generateUniqueParkingId();

        // Convert WS Call Date and Time into one datetime string
        $combinedDateTime = $row['ws_call_date'] . ' ' . $row['ws_call_time'];
        $createdAt = Carbon::createFromFormat('Y-m-d h:i:s A', $combinedDateTime)->format('Y-m-d H:i:s');

        // Convert dates to d-m-Y format
        $startDate = Carbon::createFromFormat('Y-m-d', $row['start_date'])->format('d-m-Y');
        $endDate = Carbon::createFromFormat('Y-m-d', $row['end_date'])->format('d-m-Y');
        $creationDate = Carbon::createFromFormat('Y-m-d', $row['creation_date'])->format('d-m-Y');

        if ($row['zone'] == 'KUANTAN') {
            $zone = $row['zone'] . ' - PBT Kuantan';
        } elseif ($row['zone'] == 'MACHANG') {
            $zone = $row['zone'] . ' - PBT Machang';
        } elseif ($row['zone'] == 'KUALA TERENGGANU') {
            $zone = $row['zone'] . ' - PBT Kuala Terengganu';
        } else {
            $zone = $row['zone'];
        }

        return new TrafficManagement([
            'parking_id'       => $parkingId,
            'plate_number'     => $row['plate'],
            'start_date'       => $startDate,
            'start_time'       => $row['start_time'],
            'end_date'         => $endDate,
            'end_time'         => $row['end_time'],
            'paid_amount'      => $row['paid'],
            'creation_date'    => $creationDate,
            'creation_time'    => $row['creation_time'],
            'pbt'              => $zone,
            'area'             => 'No Area',
            'state'            => 'No State',
            'terminal'         => $row['terminal'],
            'transaction_no'   => $row['transaction'],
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
