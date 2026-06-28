<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DocumentUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $document_id;
    public $content;
    public $updated_by;
    public $updated_at;

    /**
     * Create a new event instance.
     */
    public function __construct($document_id, $content, $updated_by)
    {
        $this->document_id = $document_id;
        $this->content = $content;
        $this->updated_by = $updated_by;
        $this->updated_at = now()->toDateTimeString();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        // Using PresenceChannel so we can track active users on this document
        return [
            new PresenceChannel('document.' . $this->document_id),
        ];
    }
}
