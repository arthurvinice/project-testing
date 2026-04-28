<?php

namespace App\Repositories;

use App\DTOs\Auth\RegisterDTO;
use App\DTOs\Profile\UpdateProfileDTO;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function create(RegisterDTO $dto): User
    {
        return User::create([
            'name'     => $dto->name,
            'email'    => $dto->email,
            'password' => Hash::make($dto->password),
        ]);
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function update(int $id, UpdateProfileDTO $dto): User
    {
        $user = User::findOrFail($id);

        $user->update([
            'name'  => $dto->name,
            'email' => $dto->email,
        ]);

        return $user;
    }
}
