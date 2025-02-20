<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LprCaptures extends Model
{
    use HasFactory;

    protected $fillable = [
        'captureId',
        'direction',
        'active',
        'entryMachineId',
        'entryTime',
        'entryCameraName',
        'exitMachineId',
        'exitTime',
        'exitCameraName',
        'tariffType',
        'customData'
    ];

    protected $casts = [
        'active' => 'boolean',
        'entryTime' => 'datetime',
        'exitTime' => 'datetime',
    ];
}
