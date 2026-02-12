<?php

namespace App\Application\UseCases\Like;

use App\Domain\Repositories\LikeRepositoryInterface;
use App\Domain\Repositories\PostRepositoryInterface;
use InvalidArgumentException;

class ToggleLikeUseCase
{
    public function __construct(
        private readonly LikeRepositoryInterface $likeRepository,
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(int $userId, int $postId): array
    {
        $post = $this->postRepository->findById($postId);

        if (!$post) {
            throw new InvalidArgumentException('Post not found');
        }

        if (!$this->postRepository->canUserViewPost($post, $userId)) {
            throw new InvalidArgumentException('Access denied');
        }

        $isLiked = $this->likeRepository->toggle($userId, $postId);
        $likesCount = $this->likeRepository->getLikesCount($postId);

        return [
            'liked' => $isLiked,
            'likes_count' => $likesCount,
            'message' => $isLiked ? 'Post liked' : 'Post unliked',
        ];
    }
}
