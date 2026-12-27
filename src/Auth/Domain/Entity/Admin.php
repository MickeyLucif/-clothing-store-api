<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Entity;

use Clothing\Shared\Domain\Enum\DefaultAdminRoleName;

/**
 * Framework-agnostic domain representation of an administrator account.
 * Authentication, access token issuance and password hashing stay on the
 * Eloquent/Authenticatable model, since those are framework boundary
 * concerns rather than business rules of the admin itself.
 */
final class Admin
{
    private function __construct(
        private readonly ?int $id,
        private readonly string $name,
        private readonly string $email,
        private readonly string $password,
        /** @var array<int, string> */
        private readonly array $roles,
        /** @var array<int, string> */
        private readonly array $permissions,
    ) {
    }

    public static function create(string $name, string $email, string $password): self
    {
        return new self(
            id: null,
            name: $name,
            email: $email,
            password: $password,
            roles: [],
            permissions: [],
        );
    }

    /**
     * @param  array<int, string>  $roles
     * @param  array<int, string>  $permissions
     */
    public static function reconstitute(
        int $id,
        string $name,
        string $email,
        string $password,
        array $roles,
        array $permissions,
    ): self {
        return new self(
            $id,
            $name,
            $email,
            $password,
            array_values(array_unique($roles)),
            array_values(array_unique($permissions)),
        );
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function password(): string
    {
        return $this->password;
    }

    /** @return array<int, string> */
    public function roles(): array
    {
        return $this->roles;
    }

    public function hasRole(string $role): bool
    {
        return in_array($role, $this->roles, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(DefaultAdminRoleName::SUPER_ADMIN->value);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(DefaultAdminRoleName::ADMIN->value);
    }

    /** @return array<int, string> */
    public function permissions(): array
    {
        return $this->permissions;
    }

    public function hasPermissionTo(string $permission): bool
    {
        return in_array($permission, $this->permissions, true);
    }

    public function equals(self $other): bool
    {
        return $this->id !== null && $this->id === $other->id;
    }
}
