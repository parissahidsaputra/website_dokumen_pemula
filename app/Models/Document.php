<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ulid',
        'owner_id',
        'title',
        'content',
        'last_activity_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'last_activity_at' => 'datetime',
    ];

    // ─────────────────────────────────────────────────
    // Boot — auto-generate ULID
    // ─────────────────────────────────────────────────

    /**
     * Bootstrap the model and its traits.
     * Auto-generates a ULID when a document is created.
     */
    protected static function booted(): void
    {
        static::creating(function (Document $document) {
            if (empty($document->ulid)) {
                $document->ulid = (string) \Illuminate\Support\Str::ulid();
            }
            $document->last_activity_at = now();
        });

        static::updated(function (Document $document) {
            if ($document->isDirty('content')) {
                $document->updateQuietly(['last_activity_at' => now()]);
            }
        });
    }

    // ─────────────────────────────────────────────────
    // Route Model Binding — use ULID in URLs
    // ─────────────────────────────────────────────────

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'ulid';
    }

    // ─────────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────────

    /**
     * The user who owns this document.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * All members of this document (including owner).
     */
    public function members(): HasMany
    {
        return $this->hasMany(DocumentMember::class);
    }

    /**
     * Users who are members via pivot.
     */
    public function memberUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'document_members')
                    ->withPivot('role', 'invited_by', 'joined_at')
                    ->withTimestamps();
    }

    /**
     * Version checkpoints.
     */
    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class)->latest();
    }

    /**
     * Comments on this document.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    /**
     * Users who favorited this document.
     */
    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    /**
     * Activity logs for this document.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class)->latest();
    }

    // ─────────────────────────────────────────────────
    // Scopes
    // ─────────────────────────────────────────────────

    /**
     * Scope to documents owned by the given user.
     */
    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('owner_id', $userId);
    }

    /**
     * Scope to documents shared with the given user (not owner).
     */
    public function scopeSharedWith($query, int $userId)
    {
        return $query->whereHas('members', function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->whereIn('role', ['editor', 'viewer']);
        })->where('owner_id', '!=', $userId);
    }

    // ─────────────────────────────────────────────────
    // Helper Methods
    // ─────────────────────────────────────────────────

    /**
     * Get the role of a specific user in this document.
     */
    public function getRoleFor(User $user): ?string
    {
        if ($this->owner_id === $user->id) {
            return 'owner';
        }

        $member = $this->members()->where('user_id', $user->id)->first();
        return $member?->role;
    }

    /**
     * Check if a user can edit this document.
     */
    public function canEdit(User $user): bool
    {
        $role = $this->getRoleFor($user);
        return in_array($role, ['owner', 'editor']);
    }

    /**
     * Check if a user is a member of this document.
     */
    public function hasMember(User $user): bool
    {
        return $this->owner_id === $user->id
            || $this->members()->where('user_id', $user->id)->exists();
    }

    /**
     * Get word count from plain text content.
     */
    public function getWordCountAttribute(): int
    {
        $text = strip_tags($this->content ?? '');
        return $text ? str_word_count($text) : 0;
    }
}
