<?php

namespace App\Events;

use App\Models\Alert;
use App\Models\Agency;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AlertAcknowledged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Alert  $alert;
    public Agency $agency;

    public function __construct(Alert $alert, Agency $agency)
    {
        $this->alert  = $alert;
        $this->agency = $agency;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('admin-alerts'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'AlertAcknowledged';
    }

    public function broadcastWith(): array
    {
        return [
            'id'          => (string) $this->alert->id,
            'title'       => $this->alert->title,
            'agency_name' => $this->agency->name,
        ];
    }
}
