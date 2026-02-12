<?php

namespace App\Application\DTOs;

use Illuminate\Http\UploadedFile;

class UpdateProfileDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly ?string $name = null,
        public readonly ?string $username = null,
        public readonly ?string $bio = null,
        public readonly ?UploadedFile $avatar = null,
        public readonly ?bool $isPrivate = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['user_id'],
            name: $data['name'] ?? null,
            username: isset($data['username']) ? strtolower($data['username']) : null,
            bio: $data['bio'] ?? null,
            avatar: $data['avatar'] ?? null,
            isPrivate: $data['is_private'] ?? null,
        );
    }
}
