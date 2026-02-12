<?php

namespace App\Application\UseCases\Post;

use App\Domain\Repositories\PostRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class DeletePostUseCase
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(int $postId, int $userId): void
    {
        $post = $this->postRepository->findById($postId);

        if (!$post) {
            throw new InvalidArgumentException('Post not found');
        }

        if (!$post->isOwnedBy($userId)) {
            throw new InvalidArgumentException('Unauthorized');
        }

        // Delete image
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $this->postRepository->delete($postId);
    }
}
