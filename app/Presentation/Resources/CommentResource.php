<?php

namespace App\Presentation\Resources;

use App\Domain\Entities\CommentEntity;
use Illuminate\Http\Request;

class CommentResource
{
    public function __construct(
        private readonly CommentEntity $entity,
        private readonly ?int $currentUserId = null,
    ) {}

    public static function fromEntity(CommentEntity $entity, ?int $currentUserId = null): self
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
            'post_id' => $this->entity->postId,
            'parent_id' => $this->entity->parentId,
            'body' => $this->entity->body,
            'is_owner' => $this->currentUserId !== null && $this->entity->isOwnedBy($this->currentUserId),
            'created_at' => $this->entity->createdAt?->format('c'),
        ];

        if ($this->entity->user) {
            $data['user'] = UserResource::simple($this->entity->user);
        }

        if (!empty($this->entity->replies)) {
            $data['replies'] = self::collection($this->entity->replies, $this->currentUserId);
        }

        return $data;
    }

    public static function collection(array $entities, ?int $currentUserId = null): array
    {
        return array_map(function (CommentEntity $entity) use ($currentUserId) {
            return self::fromEntity($entity, $currentUserId)->toArray();
        }, $entities);
    }
}
