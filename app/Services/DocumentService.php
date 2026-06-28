<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Document;
use App\Models\DocumentMember;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DocumentService
{
    public function __construct(
        private readonly ActivityService $activityService
    ) {}

    /**
     * Create a new document owned by the given user.
     * Also creates the owner member record for consistency.
     */
    public function create(User $user, array $data = []): Document
    {
        $document = Document::create([
            'owner_id' => $user->id,
            'title'            => $data['title'] ?? 'Untitled Document',
            'content'          => null,
            'last_activity_at' => now(),
        ]);

        // Register owner in document_members for unified querying
        DocumentMember::create([
            'document_id' => $document->id,
            'user_id'     => $user->id,
            'role'        => 'owner',
            'joined_at'   => now(),
        ]);

        // Log activity
        $this->activityService->log(
            type: Activity::TYPE_CREATE,
            description: "{$user->name} created this document",
            user: $user,
            document: $document
        );

        return $document;
    }

    /**
     * Update document title.
     */
    public function updateTitle(Document $document, string $title, User $user): Document
    {
        $document->update(['title' => $title]);

        $this->activityService->log(
            type: Activity::TYPE_EDIT,
            description: "{$user->name} renamed the document to \"{$title}\"",
            user: $user,
            document: $document
        );

        return $document->fresh();
    }

    /**
     * Update document content (autosave).
     * No activity log here — too frequent.
     */
    public function updateContent(Document $document, ?string $content): Document
    {
        $document->update([
            'content'          => $content,
            'last_activity_at' => now(),
        ]);

        return $document;
    }

    /**
     * Soft-delete a document (owner only).
     */
    public function delete(Document $document, User $user): void
    {
        $this->activityService->log(
            type: Activity::TYPE_DELETE,
            description: "{$user->name} deleted this document",
            user: $user,
            document: $document
        );

        $document->delete();
    }

    /**
     * Toggle favorite status for a user.
     */
    public function toggleFavorite(Document $document, User $user): bool
    {
        $isFavorited = $document->favoritedBy()->where('user_id', $user->id)->exists();

        if ($isFavorited) {
            $document->favoritedBy()->detach($user->id);
            return false;
        } else {
            $document->favoritedBy()->attach($user->id);
            return true;
        }
    }

    /**
     * Search documents accessible by the given user.
     */
    public function search(User $user, string $query): Collection
    {
        return Document::where(function ($q) use ($user) {
            $q->where('owner_id', $user->id)
              ->orWhereHas('members', fn($m) => $m->where('user_id', $user->id));
        })
        ->where('title', 'like', "%{$query}%")
        ->with('owner')
        ->latest('last_activity_at')
        ->limit(10)
        ->get();
    }

    /**
     * Get paginated documents owned by the user.
     */
    public function getOwnedDocuments(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return Document::ownedBy($user->id)
                        ->with(['owner', 'members.user'])
                        ->latest('last_activity_at')
                        ->paginate($perPage);
    }

    /**
     * Get documents shared with the user (editor/viewer role).
     */
    public function getSharedDocuments(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return Document::sharedWith($user->id)
                        ->with(['owner', 'members.user'])
                        ->latest('last_activity_at')
                        ->paginate($perPage);
    }

    /**
     * Get documents favorited by the user.
     */
    public function getFavoriteDocuments(User $user): Collection
    {
        return $user->favorites()
                    ->with('owner')
                    ->latest('favorites.created_at')
                    ->get();
    }

    /**
     * Get dashboard statistics for the user.
     */
    public function getDashboardStats(User $user): array
    {
        $ownedCount = Document::ownedBy($user->id)->count();

        $sharedCount = Document::whereHas('members', function ($q) use ($user) {
            $q->where('user_id', $user->id)->whereIn('role', ['editor', 'viewer']);
        })->where('owner_id', '!=', $user->id)->count();

        $favoritesCount = $user->favorites()->count();

        $collaboratorCount = DocumentMember::whereIn('document_id', function ($q) use ($user) {
            $q->select('id')->from('documents')
              ->where('owner_id', $user->id)
              ->whereNull('deleted_at');
        })->where('user_id', '!=', $user->id)->distinct('user_id')->count('user_id');

        return [
            'owned_count'        => $ownedCount,
            'shared_count'       => $sharedCount,
            'favorites_count'    => $favoritesCount,
            'collaborator_count' => $collaboratorCount,
        ];
    }
}
