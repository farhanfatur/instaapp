<?php

namespace App\Presentation\Controllers\Api;

use App\Application\DTOs\CreatePostDTO;
use App\Application\DTOs\UpdatePostDTO;
use App\Application\UseCases\Post\CreatePostUseCase;
use App\Application\UseCases\Post\DeletePostUseCase;
use App\Application\UseCases\Post\GetFeedUseCase;
use App\Application\UseCases\Post\GetPostsUseCase;
use App\Application\UseCases\Post\GetPostUseCase;
use App\Application\UseCases\Post\UpdatePostUseCase;
use App\Domain\Repositories\PostRepositoryInterface;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Presentation\Requests\CreatePostRequest;
use App\Presentation\Requests\UpdatePostRequest;
use App\Presentation\Resources\PostResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class PostController extends Controller
{
    public function __construct(
        private readonly GetPostsUseCase $getPostsUseCase,
        private readonly GetFeedUseCase $getFeedUseCase,
        private readonly GetPostUseCase $getPostUseCase,
        private readonly CreatePostUseCase $createPostUseCase,
        private readonly UpdatePostUseCase $updatePostUseCase,
        private readonly DeletePostUseCase $deletePostUseCase,
        private readonly PostRepositoryInterface $postRepository,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()?->id;
        $page = $request->get('page', 1);

        $result = $this->getPostsUseCase->execute($userId, $page);

        return response()->json([
            'posts' => PostResource::collection($result['data'], $userId),
            'meta' => $result['meta'],
        ]);
    }

    public function feed(Request $request): JsonResponse
    {
        $userId = $request->user()->id;
        $page = $request->get('page', 1);

        $result = $this->getFeedUseCase->execute($userId, $page);

        return response()->json([
            'posts' => PostResource::collection($result['data'], $userId),
            'meta' => $result['meta'],
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $userId = $request->user()?->id;
            $post = $this->getPostUseCase->execute($id, $userId);

            return response()->json([
                'post' => PostResource::fromEntity($post, $userId)->toArray($request),
            ]);
        } catch (InvalidArgumentException $e) {
            $status = $e->getMessage() === 'Access denied' ? 403 : 404;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function store(CreatePostRequest $request): JsonResponse
    {
        $dto = CreatePostDTO::fromArray([
            'user_id' => $request->user()->id,
            ...$request->validated(),
        ]);

        $post = $this->createPostUseCase->execute($dto);

        return response()->json([
            'message' => 'Post created successfully',
            'post' => PostResource::fromEntity($post, $request->user()->id)->toArray($request),
        ], 201);
    }

    public function update(UpdatePostRequest $request, int $id): JsonResponse
    {
        try {
            $dto = UpdatePostDTO::fromArray([
                'post_id' => $id,
                'user_id' => $request->user()->id,
                ...$request->validated(),
            ]);

            $post = $this->updatePostUseCase->execute($dto);

            return response()->json([
                'message' => 'Post updated successfully',
                'post' => PostResource::fromEntity($post, $request->user()->id)->toArray($request),
            ]);
        } catch (InvalidArgumentException $e) {
            $status = $e->getMessage() === 'Unauthorized' ? 403 : 404;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        try {
            $this->deletePostUseCase->execute($id, $request->user()->id);

            return response()->json([
                'message' => 'Post deleted successfully',
            ]);
        } catch (InvalidArgumentException $e) {
            $status = $e->getMessage() === 'Unauthorized' ? 403 : 404;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function userPosts(Request $request, string $username): JsonResponse
    {
        $currentUserId = $request->user()?->id;
        $page = $request->get('page', 1);

        $profileUser = $this->userRepository->findByUsername($username);

        if (!$profileUser) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $result = $this->postRepository->getUserPosts($profileUser->id, $currentUserId, $page);

        return response()->json([
            'posts' => PostResource::collection($result['data'], $currentUserId),
            'meta' => $result['meta'],
        ]);
    }
}
