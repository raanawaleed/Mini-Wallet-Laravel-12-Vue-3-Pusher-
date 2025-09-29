<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function entries(Request $request, int $walletId): JsonResponse
    {
        $limit = (int) $request->query('limit', 10);

        $entries = \App\Models\WalletEntry::where('wallet_id', $walletId)
            ->with('transfer')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();

        return response()->json(['entries' => $entries]);
    }
}
