<?php

declare(strict_types=1);

namespace Tests\Unit\Actions\Customer\Auth;

use Clothing\Auth\Application\Action\Customer\Auth\LoginAction;
use Clothing\Auth\Application\Input\Customer\Auth\LoginDataDto;
use Clothing\Auth\Application\Port\AuthServiceInterface;
use Clothing\Auth\Domain\Contracts\UserRepositoryInterface;
use Clothing\Auth\Domain\Entity\User;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Auth\AuthenticatedAccountUnavailableException;
use Clothing\Auth\Domain\Exception\Auth\EmailNotVerifiedException;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class LoginActionTest extends TestCase
{
    public function test_an_unresolvable_account_is_not_reported_as_an_unverified_email(): void
    {
        $authService = $this->authServiceAcceptingCredentialsFor(42);

        $users = Mockery::mock(UserRepositoryInterface::class);
        $users->shouldReceive('findById')->once()->with(42)->andReturnNull();

        $this->expectException(AuthenticatedAccountUnavailableException::class);

        (new LoginAction($authService, $users))($this->credentials());
    }

    public function test_an_unverified_account_reports_the_email_error_without_issuing_a_token(): void
    {
        $authService = $this->authServiceAcceptingCredentialsFor(42);

        $users = Mockery::mock(UserRepositoryInterface::class);
        $users->shouldReceive('findById')->once()->with(42)->andReturn(User::reconstitute(
            id: 42,
            name: 'Katya',
            email: 'katya@example.test',
            password: 'hashed',
            emailVerified: false,
            roles: [],
            permissions: [],
        ));

        $this->expectException(EmailNotVerifiedException::class);

        (new LoginAction($authService, $users))($this->credentials());
    }

    private function authServiceAcceptingCredentialsFor(int $userId): AuthServiceInterface&MockInterface
    {
        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('validateCredentials')->once()->with(Guard::API, Mockery::type('array'))->andReturn($userId);
        $authService->shouldNotReceive('issueToken');

        return $authService;
    }

    private function credentials(): LoginDataDto
    {
        return LoginDataDto::from([
            'email' => 'katya@example.test',
            'password' => 'password',
        ]);
    }
}
