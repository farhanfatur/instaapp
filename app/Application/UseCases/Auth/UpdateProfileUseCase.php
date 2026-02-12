<?php

namespace App\Application\UseCases\Auth;

use App\Application\DTOs\UpdateProfileDTO;
use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class UpdateProfileUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(UpdateProfileDTO $dto): UserEntity
    {
        $data = [];

        if ($dto->name !== null) {
            $data['name'] = $dto->name;
        }

        if ($dto->username !== null) {
            $data['username'] = $dto->username;
        }

        if ($dto->bio !== null) {
            $data['bio'] = $dto->bio;
        }

        if ($dto->isPrivate !== null) {
            $data['is_private'] = $dto->isPrivate;
        }

        if ($dto->avatar !== null) {
            $currentUser = $this->userRepository->findById($dto->userId);
            
            // Delete old avatar
            if ($currentUser && $currentUser->avatar) {
                Storage::disk('public')->delete($currentUser->avatar);
            }
            
            $data['avatar'] = $dto->avatar->store('avatars', 'public');
        }

        return $this->userRepository->update($dto->userId, $data);
    }
}
