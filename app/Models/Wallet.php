<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',   // stored in cents
        'currency',
    ];

    protected $casts = [
        'balance' => 'integer',
    ];

    public int $id;
    public int $user_id;
    public int $balance;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deposit(int $amount): void
    {
        $this->increment('balance', $amount);
        $this->refresh();
    }

    public function withdraw(int $amount): void
    {
        $this->decrement('balance', $amount);
        $this->refresh();
    }

    public function formattedBalance(string $symbol = '$'): string
    {
        return sprintf('%s%s', $symbol, number_format($this->balance / 100, 2));
    }
}
