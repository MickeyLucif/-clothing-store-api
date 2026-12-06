<?php

declare(strict_types=1);

namespace Tests;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Enum\Role as RoleEnum;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentUser;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;
use Laravel\Passport\ClientRepository;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /** @var array{private: string, public: string}|null */
    private static ?array $passportKeys = null;

    protected function setUp(): void
    {
        parent::setUp();

        $keys = self::passportKeys();
        config([
            'passport.private_key' => $keys['private'],
            'passport.public_key' => $keys['public'],
        ]);
    }

    /**
     * Runs inside each test's database transaction (RefreshDatabase), so the
     * clients are rolled back together with the rest of the test data. Each
     * provider gets its own client: a client without a provider would let a
     * token pass through every passport guard.
     */
    protected function afterRefreshingDatabase(): void
    {
        $clients = $this->app->make(ClientRepository::class);

        $clients->createPersonalAccessGrantClient('Test customers', 'users');
        $clients->createPersonalAccessGrantClient('Test admins', 'admins');
    }

    protected function adminToken(?EloquentAdmin $admin = null): string
    {
        $admin ??= EloquentAdmin::factory()->create();

        $token = (string) $this->postJson(route('admin.auth.login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertOk()->json('accessToken');

        $this->forgetGuards();

        return $token;
    }

    protected function customerToken(?EloquentUser $user = null): string
    {
        $user ??= EloquentUser::factory()->create();

        $token = (string) $this->postJson(route('customer.auth.login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk()->json('accessToken');

        $this->forgetGuards();

        return $token;
    }

    protected function privilegedAdmin(): EloquentAdmin
    {
        $this->seed(PermissionSeeder::class);

        $role = EloquentRole::query()->firstOrCreate([
            'name' => RoleEnum::ADMIN->value,
            'guard_name' => Guard::ADMIN->value,
        ], [
            'slug' => Str::slug(RoleEnum::ADMIN->value),
        ]);
        $role->syncPermissions(EloquentPermission::query()->where('guard_name', Guard::ADMIN->value)->get());

        return EloquentAdmin::factory()->create()->assignRole($role);
    }

    protected function forgetGuards(): void
    {
        $this->app['auth']->forgetGuards();
    }

    /** @return array{private: string, public: string} */
    private static function passportKeys(): array
    {
        if (self::$passportKeys !== null) {
            return self::$passportKeys;
        }

        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);

        if ($key === false || ! openssl_pkey_export($key, $private)) {
            throw new RuntimeException('Unable to generate a Passport test key pair.');
        }

        $details = openssl_pkey_get_details($key);

        if ($details === false) {
            throw new RuntimeException('Unable to read the Passport test public key.');
        }

        return self::$passportKeys = ['private' => $private, 'public' => $details['key']];
    }
}
