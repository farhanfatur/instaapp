<?php

namespace App\Application\UseCases\Post;

use App\Application\DTOs\UpdatePostDTO;
use App\Domain\Entities\PostEntity;
use App\Domain\Repositories\PostRepositoryInterface;
use InvalidArgumentException;

class UpdatePostUseCase
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
    ) {}

    public function execute(UpdatePostDTO $dto): PostEntity
    {
        $post = $this->postRepository->findById($dto->postId);

        if (!$post) {
            throw new InvalidArgumentException('Post not found');
        }

        if (!$post->isOwnedBy($dto->userId)) {
            throw new InvalidArgumentException('Unauthorized');
        }

        $data = [];

        if ($dto->caption !== null) {
            $data['caption'] = $dto->caption;
        }

        if ($dto->visibility !== null) {
            $data['visibility'] = $dto->visibility;
        }

        return $this->postRepository->update($dto->postId, $data);
    }
}
