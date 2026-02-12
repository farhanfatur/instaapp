<?php

namespace App\Presentation\Controllers\Api;

use App\Application\DTOs\RegisterDTO;
use App\Application\DTOs\LoginDTO;
use App\Application\DTOs\UpdateProfileDTO;
use App\Application\UseCases\Auth\RegisterUseCase;
use App\Application\UseCases\Auth\UpdateProfileUseCase;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Presentation\Requests\LoginRequest;
use App\Presentation\Requests\RegisterRequest;
use App\Presentation\Requests\UpdateProfileRequest;
use App\Presentation\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        private readonly RegisterUseCase $registerUseCase,
        private readonly UpdateProfileUseCase $updateProfileUseCase,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $dto = RegisterDTO::fromArray($request->validated());
        $result = $this->registerUseCase->execute($dto);

        // Create token using Eloquent model
        $user = \App\Models\User::find($result['user']->id);
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => $result['message'],
            'user' => UserResource::fromEntity(
                $result['user'],
                isSelf: true
            )->toArray($request),
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $dto = LoginDTO::fromArray($request->validated());
        
        $userEntity = $this->userRepository->findByEmailOrUsername($dto->login);

        if (!$userEntity || !Hash::check($dto->password, $userEntity->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
                'errors' => ['login' => ['The provided credentials are incorrect.']],
            ], 401);
        }

        $user = \App\Models\User::find($userEntity->id);
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => UserResource::fromEntity(
                $userEntity,
                isSelf: true,
                postsCount: $user->posts()->count(),
                followersCount: $this->userRepository->getFollowersCount($userEntity->id),
                followingCount: $this->userRepository->getFollowingCount($userEntity->id),
            )->toArray($request),
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $userEntity = $this->userRepository->findById($user->id);

        return response()->json([
            'user' => UserResource::fromEntity(
                $userEntity,
                isSelf: true,
                postsCount: $user->posts()->count(),
                followersCount: $this->userRepository->getFollowersCount($user->id),
                followingCount: $this->userRepository->getFollowingCount($user->id),
            )->toArray($request),
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $dto = UpdateProfileDTO::fromArray([
            'user_id' => $request->user()->id,
            ...$request->validated(),
        ]);

        $user = $this->updateProfileUseCase->execute($dto);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => UserResource::fromEntity(
                $user,
                isSelf: true,
                postsCount: $request->user()->posts()->count(),
                followersCount: $this->userRepository->getFollowersCount($request->user()->id),
                followingCount: $this->userRepository->getFollowingCount($request->user()->id),
            )->toArray($request),
        ]);
    }
}
