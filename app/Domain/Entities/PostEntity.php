<?php

namespace App\Domain\Entities;

use DateTimeInterface;

class PostEntity
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $userId,
        public readonly ?string $caption,
        public readonly ?string $image,
        public readonly string $visibility,
        public readonly ?DateTimeInterface $createdAt = null,
        public readonly ?UserEntity $user = null,
        public readonly int $likesCount = 0,
        public readonly int $commentsCount = 0,
        public readonly bool $isLiked = false,
    ) {}

    public function getImageUrl(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function isPublic(): bool
    {
        return $this->visibility === 'public';
    }

    public function isFollowersOnly(): bool
    {
        return $this->visibility === 'followers';
    }

    public function isPrivate(): bool
    {
        return $this->visibility === 'private';
    }

    public function isOwnedBy(int $userId): bool
    {
        return $this->userId === $userId;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            userId: $data['user_id'],
            caption: $data['caption'] ?? null,
            image: $data['image'] ?? null,
            visibility: $data['visibility'] ?? 'public',
            createdAt: $data['created_at'] ?? null,
            user: isset($data['user']) ? UserEntity::fromArray($data['user']) : null,
            likesCount: $data['likes_count'] ?? 0,
            commentsCount: $data['comments_count'] ?? 0,
            isLiked: $data['is_liked'] ?? false,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'caption' => $this->caption,
            'image' => $this->image,
            'image_url' => $this->getImageUrl(),
            'visibility' => $this->visibility,
            'likes_count' => $this->likesCount,
            'comments_count' => $this->commentsCount,
            'is_liked' => $this->isLiked,
            'created_at' => $this->createdAt,
        ];
    }
}
