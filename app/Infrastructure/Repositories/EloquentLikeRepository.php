<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\LikeRepositoryInterface;
use App\Models\Like;
use App\Models\User;

class EloquentLikeRepository implements LikeRepositoryInterface
{
    public function hasLiked(int $userId, int $postId): bool
    {
        return Like::where('user_id', $userId)
            ->where('post_id', $postId)
            ->exists();
    }

    public function like(int $userId, int $postId): void
    {
        Like::firstOrCreate([
            'user_id' => $userId,
            'post_id' => $postId,
        ]);
    }

    public function unlike(int $userId, int $postId): void
    {
        Like::where('user_id', $userId)
            ->where('post_id', $postId)
            ->delete();
    }

    public function toggle(int $userId, int $postId): bool
    {
        $like = Like::where('user_id', $userId)
            ->where('post_id', $postId)
            ->first();

        if ($like) {
            $like->delete();
            return false;
        }

        Like::create([
            'user_id' => $userId,
            'post_id' => $postId,
        ]);

        return true;
    }

    public function getLikesCount(int $postId): int
    {
        return Like::where('post_id', $postId)->count();
    }

    public function getLikers(int $postId, int $page = 1, int $perPage = 30): array
    {
        $likes = Like::with('user:id,name,username,avatar')
            ->where('post_id', $postId)
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $likes->map(function ($like) {
                return new UserEntity(
                    id: $like->user->id,
                    name: $like->user->name,
                    username: $like->user->username,
                    email: $like->user->email ?? '',
                    password: null,
                    avatar: $like->user->avatar,
                    bio: null,
                    createdAt: $like->user->created_at,
                );
            })->toArray(),
            'meta' => [
                'current_page' => $likes->currentPage(),
                'last_page' => $likes->lastPage(),
                'total' => $likes->total(),
            ],
        ];
    }
}
