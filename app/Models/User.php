<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'avatar',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ─────────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────────

    /**
     * Documents owned by this user.
     */
    public function ownedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'owner_id');
    }

    /**
     * Documents this user is a member of (shared with them).
     */
    public function documentMemberships(): HasMany
    {
        return $this->hasMany(DocumentMember::class);
    }

    /**
     * Documents this user has favorited.
     */
    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'favorites')
                    ->withPivot('created_at');
    }

    /**
     * Activities by this user.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    // ─────────────────────────────────────────────────
    // Helper Methods
    // ─────────────────────────────────────────────────

    /**
     * Get avatar URL or generate initials-based avatar.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        // UI Avatars — generates initials avatar
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=2563EB&color=fff&size=64&bold=true&rounded=true";
    }

    /**
     * Get user initials for display.
     */
    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', $this->name);
        $initials = collect($parts)->take(2)->map(fn($p) => strtoupper($p[0]))->join('');
        return $initials;
    }
}
