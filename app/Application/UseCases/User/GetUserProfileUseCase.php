<?php

namespace App\Application\UseCases\User;

use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\UserRepositoryInterface;
use InvalidArgumentException;

class GetUserProfileUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(string $username, ?int $currentUserId = null): array
    {
        $user = $this->userRepository->findByUsername($username);

        if (!$user) {
            throw new InvalidArgumentException('User not found');
        }

        $isFollowing = false;
        $isSelf = false;

        if ($currentUserId) {
            $isFollowing = $this->userRepository->isFollowing($currentUserId, $user->id);
            $isSelf = $currentUserId === $user->id;
        }

        return [
            'user' => $user,
            'posts_count' => 0, // Will be filled by repository
            'followers_count' => $this->userRepository->getFollowersCount($user->id),
            'following_count' => $this->userRepository->getFollowingCount($user->id),
            'is_following' => $isFollowing,
            'is_self' => $isSelf,
        ];
    }
}
