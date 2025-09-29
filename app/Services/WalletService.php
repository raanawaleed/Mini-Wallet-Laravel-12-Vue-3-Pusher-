<?php

namespace App\Services;

use App\Exceptions\InsufficientFundsException;
use App\Models\Transfer;
use App\Models\Wallet;
use App\Models\WalletEntry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Events\TransferCompleted;

final class WalletService
{
    /**
     * Perform a safe, idempotent transfer.
     *
     * @param Wallet $from
     * @param Wallet $to
     * @param int $amountCents positive integer in cents
     * @param string|null $idempotencyKey optional idempotency key
     * @param array $meta optional meta
     * @return Transfer
     *
     * @throws \InvalidArgumentException
     * @throws InsufficientFundsException
     */
    public function transfer(Wallet $from, Wallet $to, int $amountCents, ?string $idempotencyKey = null, array $meta = []): Transfer
    {
        if ($amountCents <= 0) {
            throw new \InvalidArgumentException('Amount must be > 0');
        }

        // If idempotency key exists, try to return existing successful transfer
        if ($idempotencyKey) {
            $existing = Transfer::where('idempotency_key', $idempotencyKey)->first();
            if ($existing !== null && $existing->status === 'completed') {
                return $existing;
            }
        }

        /** Use deterministic locking order to avoid deadlocks */
        $firstId = min($from->id, $to->id);
        $secondId = max($from->id, $to->id);

        return DB::transaction(function () use ($firstId, $secondId, $from, $to, $amountCents, $idempotencyKey, $meta) {
            // Lock rows
            $first = Wallet::where('id', $firstId)->lockForUpdate()->first();
            $second = Wallet::where('id', $secondId)->lockForUpdate()->first();

            $lockedFrom = ($from->id === $first->id) ? $first : $second;
            $lockedTo = ($to->id === $first->id) ? $first : $second;

            // Re-check funds
            if ($lockedFrom->balance < $amountCents) {
                throw new InsufficientFundsException('Insufficient funds');
            }

            // Create transfer skeleton (processing)
            /** @var Transfer $transfer */
            $transfer = Transfer::create([
                'uuid' => Str::uuid()->toString(),
                'from_wallet_id' => $from->id,
                'to_wallet_id' => $to->id,
                'amount' => $amountCents,
                'currency' => $from->currency ?? 'USD',
                'status' => 'processing',
                'idempotency_key' => $idempotencyKey,
                'meta' => $meta,
            ]);

            // Apply balances
            $lockedFrom->balance -= $amountCents;
            $lockedFrom->save();

            $lockedTo->balance += $amountCents;
            $lockedTo->save();

            // Create ledger entries (double-entry)
            WalletEntry::create([
                'transfer_id' => $transfer->id,
                'wallet_id' => $lockedFrom->id,
                'amount' => -$amountCents,
                'balance_after' => $lockedFrom->balance,
                'entry_type' => 'debit',
            ]);

            WalletEntry::create([
                'transfer_id' => $transfer->id,
                'wallet_id' => $lockedTo->id,
                'amount' => $amountCents,
                'balance_after' => $lockedTo->balance,
                'entry_type' => 'credit',
            ]);

            // Mark transfer completed
            $transfer->status = 'completed';
            $transfer->save();

            // Broadcast completed event now (synchronous) — you can queue this for higher load.
            TransferCompleted::dispatch($transfer);

            return $transfer->fresh();
        }, 5); // try up to 5 times on deadlock
    }
}
