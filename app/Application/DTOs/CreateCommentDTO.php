<?php

namespace App\Application\DTOs;

class CreateCommentDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly int $postId,
        public readonly string $body,
        public readonly ?int $parentId = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['user_id'],
            postId: $data['post_id'],
            body: $data['body'],
            parentId: $data['parent_id'] ?? null,
        );
    }
}
