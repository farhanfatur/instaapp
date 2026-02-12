<?php

namespace App\Application\UseCases\User;

use App\Domain\Repositories\UserRepositoryInterface;

class SearchUsersUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(string $query, ?int $currentUserId = null, int $limit = 20): array
    {
        if (strlen($query) < 2) {
            return [];
        }

        $users = $this->userRepository->search($query, $limit);

        // Add is_following info if user is authenticated
        if ($currentUserId) {
            $followingIds = $this->userRepository->getFollowingIds($currentUserId);
            
            return array_map(function ($user) use ($followingIds) {
                return [
                    'user' => $user,
                    'is_following' => in_array($user->id, $followingIds),
                ];
            }, $users);
        }

        return array_map(fn($user) => ['user' => $user, 'is_following' => false], $users);
    }
}
