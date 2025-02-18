<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PbpRegistrations extends Model
{
    use HasFactory;

    protected $fillable = [
        'machineId',
        'txnId',
        'purchaseTime',
        'startTime',
        'expiryTime',
        'plate',
        'mop',
        'amount',
        'tariffType',
        'customData'
    ];

    protected $casts = [
        'purchaseTime' => 'datetime',
        'startTime' => 'datetime',
        'expiryTime' => 'datetime',
        'customData' => 'array',
    ];
}
