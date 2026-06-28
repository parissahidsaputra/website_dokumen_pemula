<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'document_id',
        'user_id',
        'type',
        'description',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    // ─────────────────────────────────────────────────
    // Relationships
    // ─────────────────────────────────────────────────

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─────────────────────────────────────────────────
    // Activity Type Constants
    // ─────────────────────────────────────────────────

    public const TYPE_CREATE     = 'create';
    public const TYPE_EDIT       = 'edit';
    public const TYPE_DELETE     = 'delete';
    public const TYPE_SHARE      = 'share';
    public const TYPE_CHECKPOINT = 'checkpoint';
    public const TYPE_RESTORE    = 'restore';
    public const TYPE_COMMENT    = 'comment';
    public const TYPE_JOIN       = 'join';
    public const TYPE_LEAVE      = 'leave';
    public const TYPE_EXPORT     = 'export';

    /**
     * Get a human-readable icon class for the activity type.
     */
    public function getIconAttribute(): string
    {
        return match($this->type) {
            self::TYPE_CREATE     => 'document-plus',
            self::TYPE_EDIT       => 'pencil',
            self::TYPE_DELETE     => 'trash',
            self::TYPE_SHARE      => 'share',
            self::TYPE_CHECKPOINT => 'bookmark',
            self::TYPE_RESTORE    => 'arrow-path',
            self::TYPE_COMMENT    => 'chat-bubble-left',
            self::TYPE_JOIN       => 'user-plus',
            self::TYPE_LEAVE      => 'user-minus',
            self::TYPE_EXPORT     => 'arrow-down-tray',
            default               => 'information-circle',
        };
    }
}
