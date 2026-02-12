<?php

namespace App\Application\UseCases\Auth;

use App\Application\DTOs\LoginDTO;
use App\Domain\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class LoginUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function execute(LoginDTO $dto): array
    {
        $user = $this->userRepository->findByEmailOrUsername($dto->login);

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw new InvalidArgumentException('Invalid credentials');
        }

        return [
            'user' => $user,
            'message' => 'Login successful',
        ];
    }
}
