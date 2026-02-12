<?php

namespace App\Application\UseCases\Post;

use App\Application\DTOs\CreatePostDTO;
use App\Domain\Entities\PostEntity;
use App\Domain\Repositories\PostRepositoryInterface;

class CreatePostUseCase
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(CreatePostDTO $dto): PostEntity
    {
        $imagePath = $dto->image->store('posts', 'public');

        return $this->postRepository->create([
            'user_id' => $dto->userId,
            'caption' => $dto->caption,
            'image' => $imagePath,
            'visibility' => $dto->visibility,
        ]);
    }
}
