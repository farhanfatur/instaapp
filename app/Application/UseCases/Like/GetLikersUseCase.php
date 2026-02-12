<?php

namespace App\Application\UseCases\Like;

use App\Domain\Repositories\LikeRepositoryInterface;
use App\Domain\Repositories\PostRepositoryInterface;
use InvalidArgumentException;

class GetLikersUseCase
{
    public function __construct(
        private readonly LikeRepositoryInterface $likeRepository,
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(int $postId, ?int $userId = null, int $page = 1, int $perPage = 30): array
    {
        $post = $this->postRepository->findById($postId);

        if (!$post) {
            throw new InvalidArgumentException('Post not found');
        }

        if (!$this->postRepository->canUserViewPost($post, $userId)) {
            throw new InvalidArgumentException('Access denied');
        }

        return $this->likeRepository->getLikers($postId, $page, $perPage);
    }
}
