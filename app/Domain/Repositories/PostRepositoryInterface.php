<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\PostEntity;

interface PostRepositoryInterface
{
    public function findById(int $id): ?PostEntity;
    
    public function findByIdWithDetails(int $id, ?int $userId = null): ?PostEntity;
    
    public function create(array $data): PostEntity;
    
    public function update(int $id, array $data): PostEntity;
    
    public function delete(int $id): void;
    
    public function getPublicPosts(int $page = 1, int $perPage = 15, ?int $currentUserId = null): array;
    
    public function getFeedPosts(int $userId, int $page = 1, int $perPage = 15): array;
    
    public function getUserPosts(int $userId, ?int $viewerId = null, int $page = 1, int $perPage = 15): array;
    
    public function canUserViewPost(PostEntity $post, ?int $userId): bool;
}
