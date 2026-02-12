<?php

namespace App\Application\UseCases\Comment;

use App\Application\DTOs\CreateCommentDTO;
use App\Domain\Entities\CommentEntity;
use App\Domain\Repositories\CommentRepositoryInterface;
use App\Domain\Repositories\PostRepositoryInterface;
use InvalidArgumentException;

class CreateCommentUseCase
{
    public function __construct(
        private readonly CommentRepositoryInterface $commentRepository,
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(CreateCommentDTO $dto): CommentEntity
    {
        $post = $this->postRepository->findById($dto->postId);

        if (!$post) {
            throw new InvalidArgumentException('Post not found');
        }

        if (!$this->postRepository->canUserViewPost($post, $dto->userId)) {
            throw new InvalidArgumentException('Access denied');
        }

        // Verify parent comment belongs to same post
        if ($dto->parentId !== null) {
            $parentComment = $this->commentRepository->findById($dto->parentId);
            if (!$parentComment || $parentComment->postId !== $dto->postId) {
                throw new InvalidArgumentException('Invalid parent comment');
            }
        }

        return $this->commentRepository->create([
            'user_id' => $dto->userId,
            'post_id' => $dto->postId,
            'parent_id' => $dto->parentId,
            'body' => $dto->body,
        ]);
    }
}
