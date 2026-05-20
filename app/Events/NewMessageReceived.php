<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewMessageReceived implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ?string $senderAgencyId;
    public ?string $receiverAgencyId;
    public string $messageId;
    public string $senderName;
    public string $senderAgencyName;
    public string $preview;      // first 60 chars of plaintext for notification
    public string $sentAt;

    public function __construct(Message $message)
    {
        $this->messageId        = $message->id;
        $this->senderAgencyId   = $message->sender->agency_id;
        $this->receiverAgencyId = $message->receiver_agency_id;
        $this->senderName       = $message->sender->name;
        $this->senderAgencyName = $message->sender->agency->name ?? 'System Command';
        $this->preview          = mb_substr($message->body, 0, 60); // body already decrypted by accessor
        $this->sentAt           = $message->created_at->toISOString();
    }

    /**
     * Broadcast on the receiving agency's private channel.
     */
    public function broadcastOn(): array
    {
        $receiver = $this->receiverAgencyId ?: 'admin';
        return [
            new \Illuminate\Broadcasting\PrivateChannel("agency.{$receiver}.chat"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'NewMessageReceived';
    }
}
