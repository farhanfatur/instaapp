<?php

namespace App\Application\DTOs;

class RegisterDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $username,
        public readonly string $email,
        public readonly string $password,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            username: strtolower($data['username']),
            email: strtolower($data['email']),
            password: $data['password'],
        );
    }
}
