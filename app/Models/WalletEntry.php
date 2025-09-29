<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'transfer_id',
        'wallet_id',
        'amount',         // cents: negative => debit, positive => credit
        'balance_after',  // cents after applying this entry
        'entry_type',     // 'debit' | 'credit'
        'meta',
    ];

    protected $casts = [
        'amount' => 'integer',
        'balance_after' => 'integer',
        'meta' => 'array',
    ];

    public function transfer() : BelongsTo
    {
        return $this->belongsTo(Transfer::class);
    }

    public function wallet() : BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }
}
