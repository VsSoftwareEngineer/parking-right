<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'deviceId',
        'active',
        'machineId',
        'serialNumber',
        'description',
        'model',
        'areaName',
        'precinctName',
        'locationName',
        'tariffName',
        'controlledSpaces',
        'latitude',
        'longitude',
        'pbpZoneName',
        'pbpLocationName',
        'coinsTinSize',
        'notesTinSize',
    ];
}
