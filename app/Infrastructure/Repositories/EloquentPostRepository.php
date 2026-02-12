<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\PostEntity;
use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\PostRepositoryInterface;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Models\Post;
use App\Models\User;
use App\Models\Like;

class EloquentPostRepository implements PostRepositoryInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function findById(int $id): ?PostEntity
    {
        $post = Post::find($id);
        return $post ? $this->toEntity($post) : null;
    }

    public function findByIdWithDetails(int $id, ?int $userId = null): ?PostEntity
    {
        $post = Post::with(['user:id,name,username,avatar,is_private'])
            ->withCount(['likes', 'comments'])
            ->find($id);

        if (!$post) return null;

        return $this->toEntity($post, $userId);
    }

    public function create(array $data): PostEntity
    {
        $post = Post::create($data);
        $post->load('user:id,name,username,avatar,is_private');
        $post->loadCount(['likes', 'comments']);
        
        return $this->toEntity($post);
    }

    public function update(int $id, array $data): PostEntity
    {
        $post = Post::findOrFail($id);
        $post->update($data);
        $post->load('user:id,name,username,avatar,is_private');
        $post->loadCount(['likes', 'comments']);
        
        return $this->toEntity($post->fresh());
    }

    public function delete(int $id): void
    {
        Post::destroy($id);
    }

    /**
     * Get posts visible to current user (Explore page)
     * Like Instagram: shows posts from public accounts + private accounts user follows
     */
    public function getPublicPosts(int $page = 1, int $perPage = 15, ?int $currentUserId = null): array
    {
        $query = Post::with(['user:id,name,username,avatar,is_private'])
            ->withCount(['likes', 'comments']);

        if ($currentUserId) {
            $followingIds = $this->userRepository->getFollowingIds($currentUserId);
            
            $query->where(function ($q) use ($currentUserId, $followingIds) {
                // Own posts
                $q->where('user_id', $currentUserId)
                    // Posts from public accounts
                    ->orWhereHas('user', function ($userQ) {
                        $userQ->where('is_private', false);
                    })
                    // Posts from private accounts that user follows
                    ->orWhereIn('user_id', $followingIds);
            });
        } else {
            // Not logged in: only public accounts
            $query->whereHas('user', function ($q) {
                $q->where('is_private', false);
            });
        }

        $posts = $query->latest()->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $posts->map(fn($post) => $this->toEntity($post, $currentUserId))->toArray(),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'total' => $posts->total(),
            ],
        ];
    }

    /**
     * Get feed posts (Home page)
     * Like Instagram: shows posts from users you follow + your own posts
     */
    public function getFeedPosts(int $userId, int $page = 1, int $perPage = 15): array
    {
        $followingIds = $this->userRepository->getFollowingIds($userId);

        $query = Post::with(['user:id,name,username,avatar,is_private'])
            ->withCount(['likes', 'comments'])
            ->where(function ($q) use ($userId, $followingIds) {
                // Own posts
                $q->where('user_id', $userId)
                    // Posts from users you follow (you follow them = you can see all their posts)
                    ->orWhereIn('user_id', $followingIds);
            })
            ->latest();

        $posts = $query->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $posts->map(fn($post) => $this->toEntity($post, $userId))->toArray(),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'total' => $posts->total(),
            ],
        ];
    }

    /**
     * Get user's posts for profile page
     * Like Instagram: if private account, only followers can see posts
     */
    public function getUserPosts(int $userId, ?int $viewerId = null, int $page = 1, int $perPage = 15): array
    {
        $user = User::find($userId);
        
        if (!$user) {
            return ['data' => [], 'meta' => ['current_page' => 1, 'last_page' => 1, 'total' => 0]];
        }

        // Check if viewer can see posts
        $canView = $this->canViewUserPosts($user, $viewerId);
        
        if (!$canView) {
            return ['data' => [], 'meta' => ['current_page' => 1, 'last_page' => 1, 'total' => 0]];
        }

        $query = Post::with(['user:id,name,username,avatar,is_private'])
            ->withCount(['likes', 'comments'])
            ->where('user_id', $userId)
            ->latest();

        $posts = $query->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $posts->map(fn($post) => $this->toEntity($post, $viewerId))->toArray(),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'total' => $posts->total(),
            ],
        ];
    }

    /**
     * Check if viewer can see a user's posts
     * Like Instagram: public = everyone, private = only followers
     */
    private function canViewUserPosts(User $user, ?int $viewerId): bool
    {
        // Public account - everyone can see
        if (!$user->is_private) {
            return true;
        }

        // Private account, no viewer - cannot see
        if (!$viewerId) {
            return false;
        }

        // Owner can see their own posts
        if ($user->id === $viewerId) {
            return true;
        }

        // Check if viewer follows this user
        return $this->userRepository->isFollowing($viewerId, $user->id);
    }

    /**
     * Check if user can view a specific post
     * Like Instagram: based on post owner's account privacy
     */
    public function canUserViewPost(PostEntity $post, ?int $userId): bool
    {
        $postOwner = User::find($post->userId);
        
        if (!$postOwner) {
            return false;
        }

        return $this->canViewUserPosts($postOwner, $userId);
    }

    private function toEntity(Post $post, ?int $currentUserId = null): PostEntity
    {
        $isLiked = false;
        if ($currentUserId) {
            $isLiked = Like::where('user_id', $currentUserId)
                ->where('post_id', $post->id)
                ->exists();
        }

        $user = null;
        if ($post->relationLoaded('user') && $post->user) {
            $user = new UserEntity(
                id: $post->user->id,
                name: $post->user->name,
                username: $post->user->username,
                email: $post->user->email ?? '',
                password: null,
                avatar: $post->user->avatar,
                bio: $post->user->bio ?? null,
                createdAt: $post->user->created_at,
            );
        }

        return new PostEntity(
            id: $post->id,
            userId: $post->user_id,
            caption: $post->caption,
            image: $post->image,
            visibility: $post->visibility,
            createdAt: $post->created_at,
            user: $user,
            likesCount: $post->likes_count ?? 0,
            commentsCount: $post->comments_count ?? 0,
            isLiked: $isLiked,
        );
    }
}
