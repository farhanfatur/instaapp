<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\CommentEntity;

interface CommentRepositoryInterface
{
    public function findById(int $id): ?CommentEntity;
    
    public function create(array $data): CommentEntity;
    
    public function update(int $id, array $data): CommentEntity;
    
    public function delete(int $id): void;
    
    public function getPostComments(int $postId, int $page = 1, int $perPage = 20): array;
    
    public function getCommentsCount(int $postId): int;
}
