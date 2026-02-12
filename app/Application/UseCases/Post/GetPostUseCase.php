<?php

namespace App\Application\UseCases\Post;

use App\Domain\Entities\PostEntity;
use App\Domain\Repositories\PostRepositoryInterface;
use InvalidArgumentException;

class GetPostUseCase
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(int $postId, ?int $userId = null): PostEntity
    {
        $post = $this->postRepository->findByIdWithDetails($postId, $userId);

        if (!$post) {
            throw new InvalidArgumentException('Post not found');
        }

        if (!$this->postRepository->canUserViewPost($post, $userId)) {
            throw new InvalidArgumentException('Access denied');
        }

        return $post;
    }
}
