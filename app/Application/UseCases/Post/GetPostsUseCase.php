<?php

namespace App\Application\UseCases\Post;

use App\Domain\Repositories\PostRepositoryInterface;

class GetPostsUseCase
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(?int $currentUserId = null, int $page = 1, int $perPage = 15): array
    {
        return $this->postRepository->getPublicPosts($page, $perPage, $currentUserId);
    }
}
