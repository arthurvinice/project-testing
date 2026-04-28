<?php

namespace Tests\Unit\Services\Profile;

use App\DTOs\Profile\UpdateProfileDTO;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Profile\ProfileService;
use InvalidArgumentException;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class ProfileServiceTest extends TestCase
{
    private ProfileService $service;
    private MockObject $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = $this->createMock(UserRepositoryInterface::class);
        $this->service    = new ProfileService($this->repository);
    }

    // ─── Teste 1 ───────────────────────────────────────────────
    // Cenário feliz — usuário existe e é atualizado com sucesso
    public function test_update_returns_updated_user(): void
    {
        $dto  = new UpdateProfileDTO('João Atualizado', 'novo@email.com');
        $user = new User([
            'id'    => 1,
            'name'  => 'João Atualizado',
            'email' => 'novo@email.com',
        ]);

        // Simula que o usuário existe
        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with(1)
            ->willReturn($user);

        // Simula que o update retorna o usuário atualizado
        $this->repository
            ->expects($this->once())
            ->method('update')
            ->with(1, $dto)
            ->willReturn($user);

        $result = $this->service->update(1, $dto);

        // Verifica que o retorno é um User com os dados corretos
        $this->assertInstanceOf(User::class, $result);
        $this->assertEquals('João Atualizado', $result->name);
        $this->assertEquals('novo@email.com', $result->email);
    }

    // ─── Teste 2 ───────────────────────────────────────────────
    // Usuário não encontrado — deve lançar exceção
    public function test_update_throws_if_user_not_found(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Usuário não encontrado.');

        $dto = new UpdateProfileDTO('João', 'joao@email.com');

        // Simula que o usuário NÃO existe
        $this->repository
            ->method('findById')
            ->willReturn(null);

        // O update nunca deve ser chamado se o usuário não existe
        $this->repository
            ->expects($this->never())
            ->method('update');

        $this->service->update(99, $dto);
    }
}