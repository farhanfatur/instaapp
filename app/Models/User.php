<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, SoftDeletes;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'avatar',
        'bio',
        'is_private',
        'posts_count',
        'followers_count',
        'following_count',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_private' => 'boolean',
            'posts_count' => 'integer',
            'followers_count' => 'integer',
            'following_count' => 'integer',
        ];
    }

    // Relationships
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
            ->withTimestamps();
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
            ->withTimestamps();
    }

    public function isFollowing(User $user): bool
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    public function isFollowedBy(User $user): bool
    {
        return $this->followers()->where('follower_id', $user->id)->exists();
    }

    /**
     * Check if a viewer can see this user's posts
     * Like Instagram: public accounts = everyone can see, private = only followers
     */
    public function canBeViewedBy(?User $viewer): bool
    {
        // Public account - everyone can see
        if (!$this->is_private) {
            return true;
        }

        // Private account - only owner can see if no viewer
        if (!$viewer) {
            return false;
        }

        // Owner can always see their own content
        if ($viewer->id === $this->id) {
            return true;
        }

        // Followers can see private account content
        return $this->isFollowedBy($viewer);
    }

    /**
     * Check if viewer can interact (like/comment) with this user's posts
     * Like Instagram: same rules as viewing
     */
    public function canBeInteractedBy(?User $viewer): bool
    {
        return $this->canBeViewedBy($viewer);
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar 
            ? asset('storage/' . $this->avatar) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=E1306C&color=fff';
    }
}
