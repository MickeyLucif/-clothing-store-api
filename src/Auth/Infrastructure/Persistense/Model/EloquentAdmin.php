<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Model;

use Clothing\Auth\Domain\Concern\HasRolesAndPermissions;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Infrastructure\Database\Factories\AdminFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;

/**
 * @property-read int $id
 * @property string $name
 * @property string $email
 * @property string $password
 */
#[UseFactory(AdminFactory::class)]
final class EloquentAdmin extends Authenticatable implements OAuthenticatable
{
    /** @use HasFactory<AdminFactory> */
    use HasApiTokens;
    use HasFactory;
    use HasRolesAndPermissions;
    protected $table = 'admins';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /** @var list<string> */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public static function createAdmin(string $name, string $email, string $password): static
    {
        $admin = new self();
        $admin->name = $name;
        $admin->email = $email;
        $admin->password = $password;
        $admin->save();

        return $admin;
    }

    public function authorizationGuard(): Guard
    {
        return Guard::ADMIN;
    }
}
