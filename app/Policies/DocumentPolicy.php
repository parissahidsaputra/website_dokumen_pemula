<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DocumentPolicy
{
    use HandlesAuthorization;

    /**
     * Any authenticated user can create a document.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * A user can view a document if they are the owner or a member.
     */
    public function view(User $user, Document $document): bool
    {
        return $document->hasMember($user);
    }

    /**
     * Only owner and editors can edit content.
     */
    public function edit(User $user, Document $document): bool
    {
        return $document->canEdit($user);
    }

    /**
     * Only owner and editors can update the title.
     */
    public function updateTitle(User $user, Document $document): bool
    {
        return $document->canEdit($user);
    }

    /**
     * Only the owner can delete a document.
     */
    public function delete(User $user, Document $document): bool
    {
        return $document->owner_id === $user->id;
    }

    /**
     * Only the owner can manage members (invite, change role, remove).
     */
    public function manageMembers(User $user, Document $document): bool
    {
        return $document->owner_id === $user->id;
    }

    /**
     * Only the owner can restore a soft-deleted document.
     */
    public function restore(User $user, Document $document): bool
    {
        return $document->owner_id === $user->id;
    }

    /**
     * Owner and editors can create version checkpoints.
     */
    public function createCheckpoint(User $user, Document $document): bool
    {
        return $document->canEdit($user);
    }

    /**
     * Only the owner can delete checkpoints.
     */
    public function deleteCheckpoint(User $user, Document $document): bool
    {
        return $document->owner_id === $user->id;
    }

    /**
     * Any member can leave a comment.
     */
    public function comment(User $user, Document $document): bool
    {
        return $document->hasMember($user);
    }

    /**
     * Any member can export a document.
     */
    public function export(User $user, Document $document): bool
    {
        return $document->hasMember($user);
    }
}
