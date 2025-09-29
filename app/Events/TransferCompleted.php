<?php

namespace App\Events;

use App\Models\Transfer;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransferCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Transfer $transfer;

    /**
     * Create a new event instance.
     */
    public function __construct(Transfer $transfer)
    {
        $this->transfer = $transfer;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('wallet.' . $this->transfer->from_wallet_id),
            new PrivateChannel('wallet.' . $this->transfer->to_wallet_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'transfer' => [
                'id' => $this->transfer->id,
                'uuid' => $this->transfer->uuid,
                'from_wallet_id' => $this->transfer->from_wallet_id,
                'to_wallet_id' => $this->transfer->to_wallet_id,
                'amount' => $this->transfer->amount,
                'currency' => $this->transfer->currency,
                'status' => $this->transfer->status,
                'meta' => $this->transfer->meta,
                'created_at' => $this->transfer->created_at?->toDateTimeString(),
            ]
        ];
    }

    public function broadcastAs(): string
    {
        return 'TransferCompleted';
    }
}
