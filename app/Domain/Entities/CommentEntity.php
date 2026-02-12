<?php

namespace App\Domain\Entities;

use DateTimeInterface;

class CommentEntity
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $userId,
        public readonly int $postId,
        public readonly ?int $parentId,
        public readonly string $body,
        public readonly ?DateTimeInterface $createdAt = null,
        public readonly ?UserEntity $user = null,
        public readonly array $replies = [],
    ) {}

    public function isOwnedBy(int $userId): bool
    {
        return $this->userId === $userId;
    }

    public function isReply(): bool
    {
        return $this->parentId !== null;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            userId: $data['user_id'],
            postId: $data['post_id'],
            parentId: $data['parent_id'] ?? null,
            body: $data['body'],
            createdAt: $data['created_at'] ?? null,
            user: isset($data['user']) ? UserEntity::fromArray($data['user']) : null,
            replies: array_map(fn($r) => self::fromArray($r), $data['replies'] ?? []),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'post_id' => $this->postId,
            'parent_id' => $this->parentId,
            'body' => $this->body,
            'created_at' => $this->createdAt,
            'user' => $this->user?->toArray(),
            'replies' => array_map(fn($r) => $r->toArray(), $this->replies),
        ];
    }
}
