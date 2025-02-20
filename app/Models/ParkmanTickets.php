<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkmanTickets extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticketId',
        'generationMethod',
        'machineId',
        'received',
        'dateVisited',
        'closedTicket',
        'ezicomStatusChange',
        'travelTime',
        'travelDistance',
        'technician',
        'amountCoinsFound',
        'auditAmountIfReset',
        'partsUsed',
        'faultsFound',
        'actionsTaken',
        'ticketStatus',
        'labourHours'
    ];

    protected $casts = [
        'received' => 'datetime',
        'dateVisited' => 'datetime',
        'closedTicket' => 'datetime',
        'ezicomStatusChange' => 'datetime',
        'travelTime' => 'integer',
        'travelDistance' => 'integer',
        'amountCoinsFound' => 'decimal:2',
        'auditAmountIfReset' => 'decimal:2',
        'labourHours' => 'integer',
    ];

    /**
     * Define the relationship with the Device model.
     */
    public function device()
    {
        return $this->belongsTo(Device::class, 'machineId', 'machineId');
    }
}
