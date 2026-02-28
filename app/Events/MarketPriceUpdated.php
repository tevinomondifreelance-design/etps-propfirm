<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MarketPriceUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly string $symbol,
        public readonly float $price,
        public readonly string $timestamp
    ) {
    }

    public function broadcastOn(): Channel
    {
        return new Channel('market.' . strtoupper($this->symbol));
    }

    public function broadcastAs(): string
    {
        return 'market.price';
    }
}
