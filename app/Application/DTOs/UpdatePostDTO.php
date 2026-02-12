<?php

namespace App\Application\DTOs;

class UpdatePostDTO
{
    public function __construct(
        public readonly int $postId,
        public readonly int $userId,
        public readonly ?string $caption = null,
        public readonly ?string $visibility = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            postId: $data['post_id'],
            userId: $data['user_id'],
            caption: $data['caption'] ?? null,
            visibility: $data['visibility'] ?? null,
        );
    }
}
