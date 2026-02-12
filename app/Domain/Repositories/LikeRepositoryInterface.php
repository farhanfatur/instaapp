<?php

namespace App\Domain\Repositories;

interface LikeRepositoryInterface
{
    public function hasLiked(int $userId, int $postId): bool;
    
    public function like(int $userId, int $postId): void;
    
    public function unlike(int $userId, int $postId): void;
    
    public function toggle(int $userId, int $postId): bool;
    
    public function getLikesCount(int $postId): int;
    
    public function getLikers(int $postId, int $page = 1, int $perPage = 30): array;
}
