<?php

namespace App\Presentation\Resources;

use App\Domain\Entities\PostEntity;
use Illuminate\Http\Request;

class PostResource
{
    public function __construct(
        private readonly PostEntity $entity,
        private readonly ?int $currentUserId = null,
    ) {}

    public static function fromEntity(PostEntity $entity, ?int $currentUserId = null): self
    {
        return new self(
            entity: $entity,
            currentUserId: $currentUserId,
        );
    }

    public function toArray(?Request $request = null): array
    {
        $data = [
            'id' => $this->entity->id,
            'user_id' => $this->entity->userId,
            'caption' => $this->entity->caption,
            'image' => $this->entity->image,
            'image_url' => $this->entity->getImageUrl(),
            'visibility' => $this->entity->visibility,
            'likes_count' => $this->entity->likesCount,
            'comments_count' => $this->entity->commentsCount,
            'is_liked' => $this->entity->isLiked,
            'is_owner' => $this->currentUserId !== null && $this->entity->isOwnedBy($this->currentUserId),
            'created_at' => $this->entity->createdAt?->format('c'),
        ];

        if ($this->entity->user) {
            $data['user'] = UserResource::simple($this->entity->user);
        }

        return $data;
    }

    public static function collection(array $entities, ?int $currentUserId = null): array
    {
        return array_map(function (PostEntity $entity) use ($currentUserId) {
            return self::fromEntity($entity, $currentUserId)->toArray();
        }, $entities);
    }
}
