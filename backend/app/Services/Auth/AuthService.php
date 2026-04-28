<?php

namespace App\Services\Auth;

use App\DTOs\Auth\RegisterDTO;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class AuthService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function register(RegisterDTO $dto): array
    {
        $exists = $this->userRepository->findByEmail($dto->email);

        if ($exists) {
            throw new InvalidArgumentException('E-mail já cadastrado.');
        }

        $user = $this->userRepository->create($dto);

        return [
            'user'  => $user,
            'token' => $this->generateToken($user->id),
        ];
    }

    public function login(string $email, string $password): array
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new InvalidArgumentException('Credenciais inválidas.');
        }

        return [
            'user'  => $user,
            'token' => $this->generateToken($user->id),
        ];
    }

    private function generateToken(int $userId): string
    {
        $payload = [
            'iss' => config('app.url'),    // quem gerou o token
            'sub' => $userId,              // de quem é o token
            'iat' => time(),               // quando foi gerado
            'exp' => time() + 60 * 60 * 8, // quando expira (8h)
        ];

        return JWT::encode($payload, config('app.key'), 'HS256');
    }
}