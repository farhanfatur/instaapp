<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'caption',
        'image',
        'visibility',
        'likes_count',
        'comments_count',
    ];

    protected $casts = [
        'visibility' => 'string',
        'likes_count' => 'integer',
        'comments_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::created(function (Post $post) {
            $post->user()->increment('posts_count');
        });

        static::deleted(function (Post $post) {
            $post->user()->decrement('posts_count');
        });
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Accessors
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function isLikedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    /**
     * Check if a user can view this post
     * Like Instagram: depends on post owner's account privacy
     */
    public function canBeViewedBy(?User $viewer): bool
    {
        return $this->user->canBeViewedBy($viewer);
    }

    /**
     * Check if a user can interact (like/comment) with this post
     * Like Instagram: must be logged in + can view the post
     */
    public function canBeInteractedBy(?User $viewer): bool
    {
        if (!$viewer) return false;
        return $this->canBeViewedBy($viewer);
    }

    /**
     * Check if a user can edit/delete this post
     */
    public function canBeModifiedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->user_id === $user->id;
    }

    // Scopes - Updated for Instagram-like privacy
    public function scopeVisible($query, ?User $user = null)
    {
        return $query->where(function ($q) use ($user) {
            // Posts from public accounts
            $q->whereHas('user', function ($userQuery) {
                $userQuery->where('is_private', false);
            });
            
            if ($user) {
                // Own posts (always visible)
                $q->orWhere('user_id', $user->id);
                
                // Posts from private accounts that user follows
                $q->orWhere(function ($q2) use ($user) {
                    $q2->whereHas('user', function ($userQuery) use ($user) {
                        $userQuery->where('is_private', true)
                            ->whereHas('followers', function ($followerQuery) use ($user) {
                                $followerQuery->where('follower_id', $user->id);
                            });
                    });
                });
            }
        });
    }

    public function scopeFeed($query, User $user)
    {
        $followingIds = $user->following()->pluck('users.id');
        
        return $query->where(function ($q) use ($user, $followingIds) {
            // Own posts
            $q->where('user_id', $user->id)
              // Following's posts (they follow them, so can see regardless of privacy)
              ->orWhereIn('user_id', $followingIds);
        });
    }
}
