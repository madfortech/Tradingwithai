<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scalping extends Model
{
    protected $table = 'scalping';

    protected $fillable = [
        'market',
        'strike',
        'option_type',
        'timeframe',
        'support',
        'resistance',
        'sl',
        'created_at',
        'sl_hit',
        'resistance_break_pct',
        'support_break_pct',
    ];

    public $timestamps = false;

    protected $casts = [
        'strike' => 'integer',
        'support' => 'decimal:2',
        'resistance' => 'decimal:2',
        'sl' => 'decimal:2',
        'sl_hit' => 'boolean',
        'resistance_break_pct' => 'decimal:2',
        'support_break_pct' => 'decimal:2',
        'created_at' => 'datetime',
    ];
}