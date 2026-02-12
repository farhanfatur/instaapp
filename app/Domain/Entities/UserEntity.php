<?php

namespace App\Domain\Entities;

use DateTimeInterface;

class UserEntity
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly string $username,
        public readonly string $email,
        public readonly ?string $password,
        public readonly ?string $avatar,
        public readonly ?string $bio,
        public readonly bool $isPrivate = false,
        public readonly ?DateTimeInterface $createdAt = null,
    ) {}

    public function getAvatarUrl(): string
    {
        return $this->avatar 
            ? asset('storage/' . $this->avatar) 
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=E1306C&color=fff';
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'],
            username: $data['username'],
            email: $data['email'],
            password: $data['password'] ?? null,
            avatar: $data['avatar'] ?? null,
            bio: $data['bio'] ?? null,
            isPrivate: $data['is_private'] ?? false,
            createdAt: $data['created_at'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'avatar' => $this->avatar,
            'bio' => $this->bio,
            'is_private' => $this->isPrivate,
            'avatar_url' => $this->getAvatarUrl(),
            'created_at' => $this->createdAt,
        ];
    }
}
