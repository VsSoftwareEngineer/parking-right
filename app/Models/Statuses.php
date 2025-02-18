<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Statuses extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'status',
        'time',
        'error_flags',
        'warning_flags',
    ];

    protected $casts = [
        'time' => 'datetime',
        'error_flags' => 'integer',
        'warning_flags' => 'integer',
    ];
}
