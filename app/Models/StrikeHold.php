<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrikeHold extends Model
{
    protected $table = 'strikehold';

    protected $fillable = [
        'market',
        'strike',
        'option_type',
        'expiry',
        'token',
        'hold_date',
        'current_day_price',
        'contract_next_open',
        'result',
    ];

    protected $casts = [
        'strike' => 'integer',
        'hold_date' => 'date',
        'current_day_price' => 'decimal:2',
        'contract_next_open' => 'decimal:2',
    ];
}