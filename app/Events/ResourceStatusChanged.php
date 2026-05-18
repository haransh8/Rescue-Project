<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ResourceStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $agency_id;
    public $resources;
    public $name;
    public $type;

    /**
     * Create a new event instance.
     */
    public function __construct($agency_id, $resources, $name = null, $type = null)
    {
        $this->agency_id = $agency_id;
        $this->resources = $resources;
        $this->name = $name;
        $this->type = $type;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('agency-resources'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ResourceStatusChanged';
    }
}
