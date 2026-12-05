<?php

namespace App\Events;

use App\Models\Device;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeviceUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * We'll send the updated counts directly in the event
     * so the frontend doesn't have to make extra API calls.
     */
    public $stats;

    public function __construct()
    {
        $this->stats = [
            'total' => Device::count(),
            'functional' => Device::where('status', 'functional')->count(),
            'damaged' => Device::where('status', '!=', 'functional')->count(),
        ];
    }

    /**
     * Broadcast on a public channel named 'inventory'.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('inventory'),
        ];
    }

    /**
     * Optimize the payload sent to the browser.
     */
    public function broadcastWith(): array
    {
        return $this->stats;
    }
}
