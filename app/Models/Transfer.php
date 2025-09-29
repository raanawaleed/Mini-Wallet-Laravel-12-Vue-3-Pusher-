<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Transfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'from_wallet_id',
        'to_wallet_id',
        'amount',
        'currency',
        'status',
        'idempotency_key',
        'meta',
    ];

    protected $casts = [
        'amount' => 'integer',
        'meta' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (Transfer $t) {
            if (empty($t->uuid)) {
                $t->uuid = Str::uuid()->toString();
            }
        });
    }

    public function entries() : HasMany
    {
        return $this->hasMany(WalletEntry::class);
    }
}
