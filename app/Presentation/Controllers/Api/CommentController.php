<?php

namespace App\Presentation\Controllers\Api;

use App\Application\DTOs\CreateCommentDTO;
use App\Application\UseCases\Comment\CreateCommentUseCase;
use App\Application\UseCases\Comment\DeleteCommentUseCase;
use App\Application\UseCases\Comment\GetCommentsUseCase;
use App\Domain\Repositories\CommentRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Presentation\Requests\CreateCommentRequest;
use App\Presentation\Resources\CommentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class CommentController extends Controller
{
    public function __construct(
        private readonly GetCommentsUseCase $getCommentsUseCase,
        private readonly CreateCommentUseCase $createCommentUseCase,
        private readonly DeleteCommentUseCase $deleteCommentUseCase,
        private readonly CommentRepositoryInterface $commentRepository,
    ) {}

    public function index(Request $request, int $postId): JsonResponse
    {
        try {
            $userId = $request->user()?->id;
            $page = $request->get('page', 1);

            $result = $this->getCommentsUseCase->execute($postId, $userId, $page);

            return response()->json([
                'comments' => CommentResource::collection($result['data'], $userId),
                'meta' => $result['meta'],
            ]);
        } catch (InvalidArgumentException $e) {
            $status = $e->getMessage() === 'Access denied' ? 403 : 404;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function store(CreateCommentRequest $request, int $postId): JsonResponse
    {
        try {
            $dto = CreateCommentDTO::fromArray([
                'user_id' => $request->user()->id,
                'post_id' => $postId,
                ...$request->validated(),
            ]);

            $comment = $this->createCommentUseCase->execute($dto);

            return response()->json([
                'message' => 'Comment added successfully',
                'comment' => CommentResource::fromEntity($comment, $request->user()->id)
                    ->toArray($request),
            ], 201);
        } catch (InvalidArgumentException $e) {
            $status = match ($e->getMessage()) {
                'Access denied' => 403,
                'Invalid parent comment' => 422,
                default => 404,
            };
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function update(Request $request, int $commentId): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $comment = $this->commentRepository->findById($commentId);

        if (!$comment) {
            return response()->json(['message' => 'Comment not found'], 404);
        }

        if (!$comment->isOwnedBy($request->user()->id)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $updatedComment = $this->commentRepository->update($commentId, $validated);

        return response()->json([
            'message' => 'Comment updated successfully',
            'comment' => CommentResource::fromEntity($updatedComment, $request->user()->id)
                ->toArray($request),
        ]);
    }

    public function destroy(Request $request, int $commentId): JsonResponse
    {
        try {
            $this->deleteCommentUseCase->execute($commentId, $request->user()->id);

            return response()->json([
                'message' => 'Comment deleted successfully',
            ]);
        } catch (InvalidArgumentException $e) {
            $status = $e->getMessage() === 'Unauthorized' ? 403 : 404;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }
}
