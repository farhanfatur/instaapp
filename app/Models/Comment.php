<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'post_id',
        'parent_id',
        'body',
    ];

    protected static function booted(): void
    {
        static::created(function (Comment $comment) {
            $comment->post()->increment('comments_count');
        });

        static::deleted(function (Comment $comment) {
            $comment->post()->decrement('comments_count');
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    /**
     * Check if a user can delete this comment
     * Like Instagram: comment owner OR post owner can delete
     */
    public function canBeDeletedBy(?User $user): bool
    {
        if (!$user) return false;
        
        // Comment owner can delete
        if ($this->user_id === $user->id) {
            return true;
        }
        
        // Post owner can delete any comment on their post
        return $this->post->user_id === $user->id;
    }

    /**
     * Check if a user can edit this comment
     * Only comment owner can edit
     */
    public function canBeModifiedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->user_id === $user->id;
    }
}
