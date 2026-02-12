<?php

namespace App\Presentation\Controllers\Api;

use App\Application\UseCases\Like\GetLikersUseCase;
use App\Application\UseCases\Like\ToggleLikeUseCase;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Presentation\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class LikeController extends Controller
{
    public function __construct(
        private readonly ToggleLikeUseCase $toggleLikeUseCase,
        private readonly GetLikersUseCase $getLikersUseCase,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function toggle(Request $request, int $postId): JsonResponse
    {
        try {
            $result = $this->toggleLikeUseCase->execute(
                $request->user()->id,
                $postId
            );

            return response()->json($result);
        } catch (InvalidArgumentException $e) {
            $status = $e->getMessage() === 'Access denied' ? 403 : 404;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function likers(Request $request, int $postId): JsonResponse
    {
        try {
            $userId = $request->user()?->id;
            $page = $request->get('page', 1);

            $result = $this->getLikersUseCase->execute($postId, $userId, $page);

            $currentUserId = $request->user()?->id;
            $followingIds = $currentUserId 
                ? $this->userRepository->getFollowingIds($currentUserId) 
                : [];

            return response()->json([
                'likers' => array_map(function ($user) use ($followingIds) {
                    return [
                        ...UserResource::simple($user),
                        'is_following' => in_array($user->id, $followingIds),
                    ];
                }, $result['data']),
                'meta' => $result['meta'],
            ]);
        } catch (InvalidArgumentException $e) {
            $status = $e->getMessage() === 'Access denied' ? 403 : 404;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }
}
