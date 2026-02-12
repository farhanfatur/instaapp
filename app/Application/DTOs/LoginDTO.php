<?php

namespace App\Application\DTOs;

class LoginDTO
{
    public function __construct(
        public readonly string $login,
        public readonly string $password,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            login: strtolower($data['login']),
            password: $data['password'],
        );
    }
}
