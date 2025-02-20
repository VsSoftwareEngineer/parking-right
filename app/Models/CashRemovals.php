<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashRemovals extends Model
{
    use HasFactory;

    protected $fillable = [
        'machineId',
        'sequenceNumber',
        'removalTime',
        'amountCoins',
        'amountNotes',
        'tinRemoved',
        'tinInserted'
    ];

    /**
     * Define the relationship with the Device model.
     */
    public function device()
    {
        return $this->belongsTo(Device::class, 'machineId', 'machineId');
    }
}
