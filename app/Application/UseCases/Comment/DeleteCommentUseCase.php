<?php

namespace App\Application\UseCases\Comment;

use App\Domain\Repositories\CommentRepositoryInterface;
use App\Domain\Repositories\PostRepositoryInterface;
use InvalidArgumentException;

class DeleteCommentUseCase
{
    public function __construct(
        private readonly CommentRepositoryInterface $commentRepository,
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(int $commentId, int $userId): void
    {
        $comment = $this->commentRepository->findById($commentId);

        if (!$comment) {
            throw new InvalidArgumentException('Comment not found');
        }

        $post = $this->postRepository->findById($comment->postId);

        // Allow deletion by comment owner or post owner
        if (!$comment->isOwnedBy($userId) && !$post?->isOwnedBy($userId)) {
            throw new InvalidArgumentException('Unauthorized');
        }

        $this->commentRepository->delete($commentId);
    }
}
