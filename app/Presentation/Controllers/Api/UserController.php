<?php

namespace App\Presentation\Controllers\Api;

use App\Application\UseCases\User\FollowUserUseCase;
use App\Application\UseCases\User\GetUserProfileUseCase;
use App\Application\UseCases\User\SearchUsersUseCase;
use App\Application\UseCases\User\UnfollowUserUseCase;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Presentation\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class UserController extends Controller
{
    public function __construct(
        private readonly GetUserProfileUseCase $getUserProfileUseCase,
        private readonly FollowUserUseCase $followUserUseCase,
        private readonly UnfollowUserUseCase $unfollowUserUseCase,
        private readonly SearchUsersUseCase $searchUsersUseCase,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function show(Request $request, string $username): JsonResponse
    {
        try {
            $currentUserId = $request->user()?->id;
            $result = $this->getUserProfileUseCase->execute($username, $currentUserId);

            $user = \App\Models\User::where('username', $username)->first();
            $postsCount = $user ? $user->posts()->count() : 0;

            return response()->json([
                'user' => UserResource::fromEntity(
                    $result['user'],
                    isFollowing: $result['is_following'],
                    isSelf: $result['is_self'],
                    postsCount: $postsCount,
                    followersCount: $result['followers_count'],
                    followingCount: $result['following_count'],
                )->toArray($request),
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function follow(Request $request, int $userId): JsonResponse
    {
        try {
            $result = $this->followUserUseCase->execute(
                $request->user()->id,
                $userId
            );

            return response()->json($result);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function unfollow(Request $request, int $userId): JsonResponse
    {
        try {
            $result = $this->unfollowUserUseCase->execute(
                $request->user()->id,
                $userId
            );

            return response()->json($result);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function followers(Request $request, string $username): JsonResponse
    {
        $user = $this->userRepository->findByUsername($username);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $currentUserId = $request->user()?->id;
        $page = $request->get('page', 1);

        $result = $this->userRepository->getFollowers($user->id, $page);
        $followingIds = $currentUserId 
            ? $this->userRepository->getFollowingIds($currentUserId) 
            : [];

        return response()->json([
            'followers' => array_map(function ($follower) use ($followingIds) {
                return [
                    ...UserResource::simple($follower),
                    'is_following' => in_array($follower->id, $followingIds),
                ];
            }, $result['data']),
            'meta' => $result['meta'],
        ]);
    }

    public function following(Request $request, string $username): JsonResponse
    {
        $user = $this->userRepository->findByUsername($username);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $currentUserId = $request->user()?->id;
        $page = $request->get('page', 1);

        $result = $this->userRepository->getFollowing($user->id, $page);
        $followingIds = $currentUserId 
            ? $this->userRepository->getFollowingIds($currentUserId) 
            : [];

        return response()->json([
            'following' => array_map(function ($followed) use ($followingIds) {
                return [
                    ...UserResource::simple($followed),
                    'is_following' => in_array($followed->id, $followingIds),
                ];
            }, $result['data']),
            'meta' => $result['meta'],
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        $currentUserId = $request->user()?->id;

        $results = $this->searchUsersUseCase->execute($query, $currentUserId);

        return response()->json([
            'users' => array_map(function ($item) {
                return [
                    ...UserResource::simple($item['user']),
                    'is_following' => $item['is_following'],
                ];
            }, $results),
        ]);
    }
}
