<?php

namespace App\Application\UseCases\User;

use App\Domain\Repositories\UserRepositoryInterface;
use InvalidArgumentException;

class FollowUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(int $followerId, int $followingId): array
    {
        if ($followerId === $followingId) {
            throw new InvalidArgumentException('You cannot follow yourself');
        }

        $userToFollow = $this->userRepository->findById($followingId);

        if (!$userToFollow) {
            throw new InvalidArgumentException('User not found');
        }

        if ($this->userRepository->isFollowing($followerId, $followingId)) {
            throw new InvalidArgumentException('Already following this user');
        }

        $this->userRepository->follow($followerId, $followingId);

        return [
            'is_following' => true,
            'followers_count' => $this->userRepository->getFollowersCount($followingId),
            'message' => 'Successfully followed ' . $userToFollow->username,
        ];
    }
}
