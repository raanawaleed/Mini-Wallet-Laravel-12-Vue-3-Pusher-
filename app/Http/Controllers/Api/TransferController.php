<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\InsufficientFundsException;
use App\Http\Controllers\Controller;
use App\Http\Requests\TransferRequest;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;

final class TransferController extends Controller
{
    public function store(TransferRequest $request, WalletService $walletService): JsonResponse
    {
        $sender = $request->user();
        $recipient = User::where('email', $request->input('recipient_email'))->firstOrFail();

        if ($recipient->id === $sender->id) {
            return response()->json(['message' => 'Cannot transfer to yourself'], 422);
        }

        $fromWallet = $sender->wallet ?? $sender->wallet()->create(['balance' => 0]);
        $toWallet = $recipient->wallet ?? $recipient->wallet()->create(['balance' => 0]);

        $amountCents = $request->amountCents();
        $idempotencyKey = $request->idempotencyKey();

        try {
            $transfer = $walletService->transfer(
                $fromWallet,
                $toWallet,
                $amountCents,
                $idempotencyKey,
                ['initiated_by' => $sender->id]
            );
        } catch (InsufficientFundsException $e) {
            return response()->json(['message' => 'Insufficient funds'], 402);
        }

        return response()->json(['transfer' => $transfer], 201);
    }
}
