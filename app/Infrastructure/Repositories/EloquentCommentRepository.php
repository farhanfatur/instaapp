<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\CommentEntity;
use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\CommentRepositoryInterface;
use App\Models\Comment;

class EloquentCommentRepository implements CommentRepositoryInterface
{
    public function findById(int $id): ?CommentEntity
    {
        $comment = Comment::with('user:id,name,username,avatar')->find($id);
        return $comment ? $this->toEntity($comment) : null;
    }

    public function create(array $data): CommentEntity
    {
        $comment = Comment::create($data);
        $comment->load('user:id,name,username,avatar');
        
        return $this->toEntity($comment);
    }

    public function update(int $id, array $data): CommentEntity
    {
        $comment = Comment::findOrFail($id);
        $comment->update($data);
        $comment->load('user:id,name,username,avatar');
        
        return $this->toEntity($comment->fresh());
    }

    public function delete(int $id): void
    {
        Comment::destroy($id);
    }

    public function getPostComments(int $postId, int $page = 1, int $perPage = 20): array
    {
        $comments = Comment::with(['user:id,name,username,avatar', 'replies.user:id,name,username,avatar'])
            ->where('post_id', $postId)
            ->whereNull('parent_id')
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $comments->map(fn($comment) => $this->toEntity($comment))->toArray(),
            'meta' => [
                'current_page' => $comments->currentPage(),
                'last_page' => $comments->lastPage(),
                'total' => $comments->total(),
            ],
        ];
    }

    public function getCommentsCount(int $postId): int
    {
        return Comment::where('post_id', $postId)->count();
    }

    private function toEntity(Comment $comment): CommentEntity
    {
        $user = null;
        if ($comment->relationLoaded('user') && $comment->user) {
            $user = new UserEntity(
                id: $comment->user->id,
                name: $comment->user->name,
                username: $comment->user->username,
                email: $comment->user->email ?? '',
                password: null,
                avatar: $comment->user->avatar,
                bio: null,
                createdAt: $comment->user->created_at,
            );
        }

        $replies = [];
        if ($comment->relationLoaded('replies')) {
            $replies = $comment->replies->map(fn($reply) => $this->toEntity($reply))->toArray();
        }

        return new CommentEntity(
            id: $comment->id,
            userId: $comment->user_id,
            postId: $comment->post_id,
            parentId: $comment->parent_id,
            body: $comment->body,
            createdAt: $comment->created_at,
            user: $user,
            replies: $replies,
        );
    }
}
