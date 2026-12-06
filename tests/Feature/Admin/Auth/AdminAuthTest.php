<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Auth;

use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Exception\Auth\AuthErrorCode;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_receives_a_token_with_valid_credentials(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->postJson(route('admin.auth.login'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['accessToken', 'tokenType', 'expiresIn'])
            ->assertJsonPath('tokenType', 'bearer');
    }

    public function test_admin_login_fails_with_wrong_password(): void
    {
        $admin = Admin::factory()->create();

        $this->postJson(route('admin.auth.login'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('domainError', AuthErrorCode::INVALID_CREDENTIALS);
    }

    public function test_admin_login_is_throttled_after_five_failed_attempts(): void
    {
        $admin = Admin::factory()->create();
        $credentials = ['email' => $admin->email, 'password' => 'wrong-password'];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('admin.auth.login'), $credentials)->assertUnauthorized();
        }

        $this->postJson(route('admin.auth.login'), $credentials)
            ->assertStatus(429)
            ->assertJsonPath('domainError', AuthErrorCode::TOO_MANY_LOGIN_ATTEMPTS);

        RateLimiter::clear('admin|'.mb_strtolower($admin->email).'|127.0.0.1');
    }

    public function test_admin_can_read_its_own_account(): void
    {
        $admin = Admin::factory()->create();

        $this->withToken($this->adminToken($admin))
            ->getJson(route('admin.auth.admin'))
            ->assertOk()
            ->assertJsonPath('email', $admin->email)
            ->assertJsonPath('roles', []);
    }

    public function test_admin_can_logout(): void
    {
        $this->withToken($this->adminToken())
            ->postJson(route('admin.auth.logout'))
            ->assertOk()
            ->assertJsonPath('message', 'Successfully logged out.');
    }

    public function test_a_logged_out_token_is_rejected(): void
    {
        $token = $this->adminToken();

        $this->withToken($token)
            ->postJson(route('admin.auth.logout'))
            ->assertOk();
        $this->forgetGuards();

        $this->withToken($token)
            ->getJson(route('admin.auth.admin'))
            ->assertUnauthorized();
    }

    public function test_an_expired_token_is_rejected(): void
    {
        $token = $this->adminToken();
        $this->travel((int) config('passport.personal_access_token_ttl') + 1)->minutes();

        $this->withToken($token)
            ->getJson(route('admin.auth.admin'))
            ->assertUnauthorized();
    }

    public function test_a_customer_token_is_rejected_by_the_admin_guard_even_when_ids_match(): void
    {
        $customer = EloquentUser::factory()->create();
        Admin::factory()->create(['id' => $customer->id]);

        $this->withToken($this->customerToken($customer))
            ->getJson(route('admin.auth.admin'))
            ->assertUnauthorized();
    }

    public function test_admin_endpoints_reject_a_customer_token(): void
    {
        $this->withToken($this->customerToken())
            ->getJson(route('admin.auth.admin'))
            ->assertUnauthorized();
    }

    public function test_the_customer_login_cannot_lock_an_admin_out(): void
    {
        $admin = Admin::factory()->create();

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->postJson(route('customer.auth.login'), [
                'email' => $admin->email,
                'password' => 'wrong-password',
            ]);
        }

        $this->postJson(route('admin.auth.login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertOk();
    }
}
