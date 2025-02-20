<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Statuses extends Model
{
    use HasFactory;

    protected $fillable = [
        'machineId',
        'status',
        'time',
        'errorFlags',
        'warningFlags',
    ];

    protected $casts = [
        'time' => 'datetime',
        'errorFlags' => 'integer',
        'warningFlags' => 'integer',
    ];

    /**
     * Define the relationship with the Device model.
     */
    public function device()
    {
        return $this->belongsTo(Device::class, 'machineId', 'machineId');
    }
}
