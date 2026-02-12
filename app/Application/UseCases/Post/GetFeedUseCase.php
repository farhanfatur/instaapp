<?php

namespace App\Application\UseCases\Post;

use App\Domain\Repositories\PostRepositoryInterface;

class GetFeedUseCase
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(int $userId, int $page = 1, int $perPage = 15): array
    {
        return $this->postRepository->getFeedPosts($userId, $page, $perPage);
    }
}
