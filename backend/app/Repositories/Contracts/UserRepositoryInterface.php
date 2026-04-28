<?php

namespace App\Repositories\Contracts;

use App\DTOs\Auth\RegisterDTO;
use App\DTOs\Profile\UpdateProfileDTO;
use App\Models\User;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?User;
    public function create(RegisterDTO $dto): User;
    public function findById(int $id): ?User;
    public function update(int $id, UpdateProfileDTO $dto): User;

}