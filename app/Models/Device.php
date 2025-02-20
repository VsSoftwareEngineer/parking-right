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

    /**
     * Define the relationship with the CashRemovals model.
     */
    public function cashRemovals()
    {
        return $this->hasMany(CashRemovals::class, 'machineId', 'machineId');
    }

    public function transaction()
    {
        return $this->hasMany(Transaction::class, 'machineId', 'machineId');
    }

    public function status()
    {
        return $this->hasMany(Statuses::class, 'machineId', 'machineId');
    }

    public function pbpRegistration()
    {
        return $this->hasMany(PbpRegistrations::class, 'machineId', 'machineId');
    }

    public function events()
    {
        return $this->hasMany(Events::class, 'machineId', 'machineId');
    }

    public function parkmanTicket()
    {
        return $this->hasMany(ParkmanTickets::class, 'machineId', 'machineId');
    }
}
