<?php

namespace Tests\Unit;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Services\UserService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    public function test_create_a_user(): void
    {
        $mock = Mockery::mock(UserRepositoryInterface::class);

        $mock->shouldReceive('create')
            ->once()
            ->andReturn((object)['name' => 'Teste', 'email' => 'test@test.com', 'password' => '123']);

        $service = new UserService($mock);

        $result = $service->register(['name' => 'Teste', 'email' => 'test@test.com', 'password' => '123']);

        $this->assertEquals('Teste', $result->name);
    }

    public function test_check_returns_user_with_valid_credentials(): void
    {
        $hashedPassword = password_hash('secret', PASSWORD_BCRYPT);

        $user = (object)[
            'email'    => 'test@test.com',
            'password' => $hashedPassword,
        ];

        $mock = Mockery::mock(UserRepositoryInterface::class);
        $mock->shouldReceive('findUserByEmail')
            ->once()
            ->with('test@test.com')
            ->andReturn($user);

        Hash::shouldReceive('check')
            ->once()
            ->with('secret', $hashedPassword)
            ->andReturn(true);

        $service = new UserService($mock);
        $result  = $service->check('test@test.com', 'secret');

        $this->assertEquals($user, $result);
    }

    public function test_check_throws_validation_exception_when_user_not_found(): void
    {
        $mock = Mockery::mock(UserRepositoryInterface::class);
        $mock->shouldReceive('findUserByEmail')
            ->once()
            ->with('unknown@test.com')
            ->andReturn(null);

        $service = new UserService($mock);

        $this->expectException(ValidationException::class);
        $service->check('unknown@test.com', 'secret');
    }

    public function test_check_throws_validation_exception_when_password_is_wrong(): void
    {
        $hashedPassword = password_hash('correct', PASSWORD_BCRYPT);

        $user = (object)[
            'email'    => 'test@test.com',
            'password' => $hashedPassword,
        ];

        $mock = Mockery::mock(UserRepositoryInterface::class);
        $mock->shouldReceive('findUserByEmail')
            ->once()
            ->with('test@test.com')
            ->andReturn($user);

        Hash::shouldReceive('check')
            ->once()
            ->with('wrong', $hashedPassword)
            ->andReturn(false);

        $service = new UserService($mock);

        $this->expectException(ValidationException::class);
        $service->check('test@test.com', 'wrong');
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
