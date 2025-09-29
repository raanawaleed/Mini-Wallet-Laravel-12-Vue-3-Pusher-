<?php

namespace App\Broadcasts;

use App\Models\Transfer;

final class TransferBroadcast
{
    public static function payload(Transfer $t): array
    {
        return [
            'id' => $t->id,
            'uuid' => $t->uuid,
            'from_wallet_id' => $t->from_wallet_id,
            'to_wallet_id' => $t->to_wallet_id,
            'amount' => $t->amount,
            'currency' => $t->currency,
            'status' => $t->status,
            'meta' => $t->meta,
            'created_at' => $t->created_at?->toDateTimeString(),
        ];
    }
}
