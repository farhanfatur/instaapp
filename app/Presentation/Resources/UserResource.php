<?php

namespace App\Presentation\Resources;

use App\Domain\Entities\UserEntity;
use Illuminate\Http\Request;

class UserResource
{
    public function __construct(
        private readonly UserEntity $entity,
        private readonly bool $isFollowing = false,
        private readonly bool $isSelf = false,
        private readonly ?int $postsCount = null,
        private readonly ?int $followersCount = null,
        private readonly ?int $followingCount = null,
    ) {}

    public static function fromEntity(
        UserEntity $entity,
        bool $isFollowing = false,
        bool $isSelf = false,
        ?int $postsCount = null,
        ?int $followersCount = null,
        ?int $followingCount = null,
    ): self {
        return new self(
            entity: $entity,
            isFollowing: $isFollowing,
            isSelf: $isSelf,
            postsCount: $postsCount,
            followersCount: $followersCount,
            followingCount: $followingCount,
        );
    }

    public function toArray(?Request $request = null): array
    {
        $data = [
            'id' => $this->entity->id,
            'name' => $this->entity->name,
            'username' => $this->entity->username,
            'avatar' => $this->entity->avatar,
            'avatar_url' => $this->entity->getAvatarUrl(),
            'bio' => $this->entity->bio,
            'created_at' => $this->entity->createdAt?->format('c'),
        ];

        if ($this->isSelf) {
            $data['email'] = $this->entity->email;
        }

        if (!$this->isSelf) {
            $data['is_following'] = $this->isFollowing;
        }

        $data['is_self'] = $this->isSelf;

        if ($this->postsCount !== null) {
            $data['posts_count'] = $this->postsCount;
        }
        if ($this->followersCount !== null) {
            $data['followers_count'] = $this->followersCount;
        }
        if ($this->followingCount !== null) {
            $data['following_count'] = $this->followingCount;
        }

        return $data;
    }

    public static function simple(UserEntity $entity): array
    {
        return [
            'id' => $entity->id,
            'name' => $entity->name,
            'username' => $entity->username,
            'avatar' => $entity->avatar,
            'avatar_url' => $entity->getAvatarUrl(),
        ];
    }

    public static function collection(array $entities, ?int $currentUserId = null, array $followingIds = []): array
    {
        return array_map(function (UserEntity $entity) use ($currentUserId, $followingIds) {
            return self::fromEntity(
                entity: $entity,
                isFollowing: in_array($entity->id, $followingIds),
                isSelf: $entity->id === $currentUserId,
            )->toArray();
        }, $entities);
    }
}
