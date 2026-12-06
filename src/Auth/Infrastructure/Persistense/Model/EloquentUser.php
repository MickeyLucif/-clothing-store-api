<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Model;

use Clothing\Auth\Domain\Concern\HasRolesAndPermissions;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Infrastructure\Database\Factories\UserFactory;
use Clothing\Auth\Infrastructure\Notification\Customer\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;

/**
 * @property-read int $id
 * @property string $name
 * @property string $email
 * @property string $password
 */
#[UseFactory(UserFactory::class)]
final class EloquentUser extends Authenticatable implements MustVerifyEmail, OAuthenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens;
    use HasFactory;
    use HasRolesAndPermissions;
    use Notifiable;
    protected $table = 'users';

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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public static function createUser(string $name, string $email, string $password): static
    {
        $user = new self();
        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->save();

        return $user;
    }

    public static function findByEmail(string $email): ?static
    {
        return self::query()->where('email', $email)->first();
    }

    public static function findById(int $id): ?static
    {
        return self::query()->find($id);
    }

    public function authorizationGuard(): Guard
    {
        return Guard::API;
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification());
    }
}
