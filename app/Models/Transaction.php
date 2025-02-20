<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'transactionId',
        'machineId',
        'mop',
        'txnType',
        'approval',
        'txnId',
        'amount',
        'txnTime',
        'txnExpiry',
        'plate',
        'cardType',
        'cardNumber',
        'authCode',
        'DpsTxnRef'
    ];

    /**
     * Define the relationship with the Device model.
     */
    public function device()
    {
        return $this->belongsTo(Device::class, 'machineId', 'machineId');
    }
}
