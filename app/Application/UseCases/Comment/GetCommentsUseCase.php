<?php

namespace App\Application\UseCases\Comment;

use App\Domain\Repositories\CommentRepositoryInterface;
use App\Domain\Repositories\PostRepositoryInterface;
use InvalidArgumentException;

class GetCommentsUseCase
{
    public function __construct(
        private readonly CommentRepositoryInterface $commentRepository,
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(int $postId, ?int $userId = null, int $page = 1, int $perPage = 20): array
    {
        $post = $this->postRepository->findById($postId);

        if (!$post) {
            throw new InvalidArgumentException('Post not found');
        }

        if (!$this->postRepository->canUserViewPost($post, $userId)) {
            throw new InvalidArgumentException('Access denied');
        }

        return $this->commentRepository->getPostComments($postId, $page, $perPage);
    }
}
