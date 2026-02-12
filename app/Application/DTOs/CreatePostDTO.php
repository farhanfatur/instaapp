<?php

namespace App\Application\DTOs;

use Illuminate\Http\UploadedFile;

class CreatePostDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly ?string $caption,
        public readonly UploadedFile $image,
        public readonly string $visibility = 'public',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['user_id'],
            caption: $data['caption'] ?? null,
            image: $data['image'],
            visibility: $data['visibility'] ?? 'public',
        );
    }
}
