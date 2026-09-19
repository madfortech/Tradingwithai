<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GapRecord extends Model
{
    protected $fillable = [
        'token',
        'symbol',
        'type',
        'gap_date',
        'interval',
        'gap_type',
        'gap_from',
        'gap_to',
        'gap_size',
        'status',
        'filled_date',
    ];

    protected $casts = [
        'gap_date' => 'date',
        'filled_date' => 'datetime',
        'gap_from' => 'float',
        'gap_to' => 'float',
        'gap_size' => 'float',
    ];
}