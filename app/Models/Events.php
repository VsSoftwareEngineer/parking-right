<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    use HasFactory;

    protected $fillable = [
        'machineId',
        'eventTime',
        'eventType',
        'eventLevel',
        'eventId',
        'eventName',
        'eventDetails'
    ];

    /**
     * Define the relationship with the Device model.
     */
    public function device()
    {
        return $this->belongsTo(Device::class, 'machineId', 'machineId');
    }
}
