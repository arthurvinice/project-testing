<?php

namespace App\Services\Profile;

use App\DTOs\Profile\UpdateProfileDTO;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use InvalidArgumentException;

class ProfileService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function update(int $userId, UpdateProfileDTO $dto): User
    {
        $user = $this->userRepository->findById($userId);

        if (! $user) {
            throw new InvalidArgumentException('Usuário não encontrado.');
        }

        return $this->userRepository->update($userId, $dto);
    }
}