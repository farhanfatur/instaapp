<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Follow extends Model
{
    protected $fillable = [
        'follower_id',
        'following_id',
    ];

    protected static function booted(): void
    {
        static::created(function (Follow $follow) {
            // Increment following_count untuk follower
            User::where('id', $follow->follower_id)->increment('following_count');
            // Increment followers_count untuk yang difollow
            User::where('id', $follow->following_id)->increment('followers_count');
        });

        static::deleted(function (Follow $follow) {
            // Decrement following_count untuk follower
            User::where('id', $follow->follower_id)->decrement('following_count');
            // Decrement followers_count untuk yang difollow
            User::where('id', $follow->following_id)->decrement('followers_count');
        });
    }

    public function follower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    public function following(): BelongsTo
    {
        return $this->belongsTo(User::class, 'following_id');
    }
}
