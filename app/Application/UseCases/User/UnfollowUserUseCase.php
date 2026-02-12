<?php

namespace App\Application\UseCases\User;

use App\Domain\Repositories\UserRepositoryInterface;
use InvalidArgumentException;

class UnfollowUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(int $followerId, int $followingId): array
    {
        $userToUnfollow = $this->userRepository->findById($followingId);

        if (!$userToUnfollow) {
            throw new InvalidArgumentException('User not found');
        }

        if (!$this->userRepository->isFollowing($followerId, $followingId)) {
            throw new InvalidArgumentException('Not following this user');
        }

        $this->userRepository->unfollow($followerId, $followingId);

        return [
            'is_following' => false,
            'followers_count' => $this->userRepository->getFollowersCount($followingId),
            'message' => 'Successfully unfollowed ' . $userToUnfollow->username,
        ];
    }
}
