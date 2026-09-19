<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoldRecord extends Model
{
    protected $table = 'hold_records';

    protected $fillable = [
        'type',
        'strike',
        'expiry',
        'token',
        'symbol',
        'hold_date',
        'next_trading_date',
        'entry_price',
        'next_day_open',
        'peak_price',
        'final_price',
        'peak_gain_pct',
        'final_gain_pct',
        'result',
        'tracking',
    ];

    protected $casts = [
        'hold_date' => 'date',
        'next_trading_date' => 'date',

        'entry_price' => 'decimal:2',
        'next_day_open' => 'decimal:2',
        'peak_price' => 'decimal:2',
        'final_price' => 'decimal:2',

        'peak_gain_pct' => 'decimal:2',
        'final_gain_pct' => 'decimal:2',

        'tracking' => 'array',
    ];
}