<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Models\User;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(int $id): ?UserEntity
    {
        $user = User::find($id);
        return $user ? $this->toEntity($user) : null;
    }

    public function findByEmail(string $email): ?UserEntity
    {
        $user = User::where('email', strtolower($email))->first();
        return $user ? $this->toEntity($user) : null;
    }

    public function findByUsername(string $username): ?UserEntity
    {
        $user = User::where('username', strtolower($username))->first();
        return $user ? $this->toEntity($user) : null;
    }

    public function findByEmailOrUsername(string $login): ?UserEntity
    {
        $user = User::where('email', strtolower($login))
            ->orWhere('username', strtolower($login))
            ->first();
        return $user ? $this->toEntity($user, includePassword: true) : null;
    }

    public function create(array $data): UserEntity
    {
        $user = User::create($data);
        return $this->toEntity($user);
    }

    public function update(int $id, array $data): UserEntity
    {
        $user = User::findOrFail($id);
        $user->update($data);
        return $this->toEntity($user->fresh());
    }

    public function search(string $query, int $limit = 20): array
    {
        $users = User::where('username', 'like', "%{$query}%")
            ->orWhere('name', 'like', "%{$query}%")
            ->limit($limit)
            ->get();

        return $users->map(fn($user) => $this->toEntity($user))->toArray();
    }

    public function getFollowers(int $userId, int $page = 1, int $perPage = 30): array
    {
        $user = User::findOrFail($userId);
        
        $followers = $user->followers()
            ->select('users.id', 'name', 'username', 'avatar')
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $followers->map(fn($u) => $this->toEntity($u))->toArray(),
            'meta' => [
                'current_page' => $followers->currentPage(),
                'last_page' => $followers->lastPage(),
                'total' => $followers->total(),
            ],
        ];
    }

    public function getFollowing(int $userId, int $page = 1, int $perPage = 30): array
    {
        $user = User::findOrFail($userId);
        
        $following = $user->following()
            ->select('users.id', 'name', 'username', 'avatar')
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $following->map(fn($u) => $this->toEntity($u))->toArray(),
            'meta' => [
                'current_page' => $following->currentPage(),
                'last_page' => $following->lastPage(),
                'total' => $following->total(),
            ],
        ];
    }

    public function isFollowing(int $followerId, int $followingId): bool
    {
        $follower = User::find($followerId);
        if (!$follower) return false;
        
        return $follower->following()->where('following_id', $followingId)->exists();
    }

    public function follow(int $followerId, int $followingId): void
    {
        $follower = User::findOrFail($followerId);
        $follower->following()->attach($followingId);
    }

    public function unfollow(int $followerId, int $followingId): void
    {
        $follower = User::findOrFail($followerId);
        $follower->following()->detach($followingId);
    }

    public function getFollowersCount(int $userId): int
    {
        return User::findOrFail($userId)->followers()->count();
    }

    public function getFollowingCount(int $userId): int
    {
        return User::findOrFail($userId)->following()->count();
    }

    public function getFollowingIds(int $userId): array
    {
        $user = User::find($userId);
        if (!$user) return [];
        
        return $user->following()->pluck('users.id')->toArray();
    }

    private function toEntity(User $user, bool $includePassword = false): UserEntity
    {
        return new UserEntity(
            id: $user->id,
            name: $user->name,
            username: $user->username,
            email: $user->email,
            password: $includePassword ? $user->password : null,
            avatar: $user->avatar,
            bio: $user->bio,
            isPrivate: $user->is_private ?? false,
            createdAt: $user->created_at,
        );
    }
}
