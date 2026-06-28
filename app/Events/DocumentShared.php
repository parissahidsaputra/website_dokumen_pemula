<?php

namespace App\Events;

use App\Models\Document;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DocumentShared implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int    $invitedUserId;
    public string $documentUlid;
    public string $documentTitle;
    public string $invitedByName;
    public string $role;
    public string $documentUrl;

    /**
     * Create a new event instance.
     */
    public function __construct(Document $document, User $invitedUser, User $invitedBy, string $role)
    {
        $this->invitedUserId  = $invitedUser->id;
        $this->documentUlid   = $document->ulid;
        $this->documentTitle  = $document->title;
        $this->invitedByName  = $invitedBy->name;
        $this->role           = $role;
        $this->documentUrl    = route('documents.show', $document);
    }

    /**
     * Broadcast on a private channel for the invited user only.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->invitedUserId),
        ];
    }

    /**
     * The event name as seen by the JavaScript client.
     */
    public function broadcastAs(): string
    {
        return 'DocumentShared';
    }
}
