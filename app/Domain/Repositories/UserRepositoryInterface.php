<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\UserEntity;

interface UserRepositoryInterface
{
    public function findById(int $id): ?UserEntity;
    
    public function findByEmail(string $email): ?UserEntity;
    
    public function findByUsername(string $username): ?UserEntity;
    
    public function findByEmailOrUsername(string $login): ?UserEntity;
    
    public function create(array $data): UserEntity;
    
    public function update(int $id, array $data): UserEntity;
    
    public function search(string $query, int $limit = 20): array;
    
    public function getFollowers(int $userId, int $page = 1, int $perPage = 30): array;
    
    public function getFollowing(int $userId, int $page = 1, int $perPage = 30): array;
    
    public function isFollowing(int $followerId, int $followingId): bool;
    
    public function follow(int $followerId, int $followingId): void;
    
    public function unfollow(int $followerId, int $followingId): void;
    
    public function getFollowersCount(int $userId): int;
    
    public function getFollowingCount(int $userId): int;
    
    public function getFollowingIds(int $userId): array;
}
