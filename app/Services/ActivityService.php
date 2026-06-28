<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Document;
use App\Models\User;

class ActivityService
{
    /**
     * Log an activity to the activities table.
     *
     * @param  string       $type        Activity type constant from Activity model
     * @param  string       $description Human-readable description
     * @param  User         $user        The user who performed the action
     * @param  Document|null $document   The related document (if any)
     * @param  array        $metadata    Optional JSON metadata
     */
    public function log(
        string $type,
        string $description,
        User $user,
        ?Document $document = null,
        array $metadata = []
    ): Activity {
        return Activity::create([
            'type'        => $type,
            'description' => $description,
            'user_id'     => $user->id,
            'document_id' => $document?->id,
            'metadata'    => $metadata ?: null,
        ]);
    }
}
