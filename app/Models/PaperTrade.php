<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'instrument',
    'symbol',
    'exchange',
    'token',
    'side',
    'qty',
    'margin_blocked',
    'buy_avg',
    'buy_date',
    'sell_avg',
    'sell_date',
    'realised_pnl',
    'status',
])]
class PaperTrade extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
