<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Entity;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Domain\Exception\Role\InvalidRoleNameException;
use Clothing\Auth\Domain\Exception\Role\SystemRoleModificationException;

/**
 * Framework-agnostic domain representation of a role: it owns its own
 * invariants (a valid name, a stable slug, and a system role that cannot
 * be renamed, re-guarded or deleted) instead of exposing them as public
 * properties for something else to validate. System roles are the ones
 * created through a console command; granting/revoking permissions is
 * exempt from that protection since the system must always be able to
 * keep a system role's permission set up to date.
 */
final class Role
{
    private const int MAX_NAME_LENGTH = 255;

    /** @var array<int, string> */
    private array $permissions;

    /**
     * @param  array<int, string>  $permissions
     */
    private function __construct(
        private readonly ?int $id,
        private string $name,
        private readonly string $slug,
        private Guard $guard,
        array $permissions,
        private readonly bool $isSystem,
    ) {
        $this->permissions = array_values(array_unique($permissions));
    }

    public static function create(string $name, Guard $guard, bool $isSystem = false): self
    {
        $name = self::assertValidName($name);

        return new self(
            id: null,
            name: $name,
            slug: self::slugify($name),
            guard: $guard,
            permissions: [],
            isSystem: $isSystem,
        );
    }

    /**
     * @param  array<int, string>  $permissions
     */
    public static function reconstitute(
        int $id,
        string $name,
        string $slug,
        Guard $guard,
        array $permissions,
        bool $isSystem,
    ): self {
        return new self($id, $name, $slug, $guard, $permissions, $isSystem);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function slug(): string
    {
        return $this->slug;
    }

    public function guard(): Guard
    {
        return $this->guard;
    }

    /** @return array<int, string> */
    public function permissions(): array
    {
        return $this->permissions;
    }

    public function isSystem(): bool
    {
        return $this->isSystem;
    }

    public function rename(string $name): void
    {
        $this->guardAgainstSystemRole();

        $this->name = self::assertValidName($name);
    }

    public function changeGuard(Guard $guard): void
    {
        $this->guardAgainstSystemRole();

        $this->guard = $guard;
    }

    public function grantPermission(string $permission): void
    {
        if (! $this->hasPermission($permission)) {
            $this->permissions[] = $permission;
        }
    }

    public function revokePermission(string $permission): void
    {
        $this->permissions = array_values(array_diff($this->permissions, [$permission]));
    }

    /** @param array<int,string> $permissions */
    public function syncPermissions(array $permissions): void
    {
        $this->permissions = $permissions;
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions, true);
    }

    public function isForGuard(Guard $guard): bool
    {
        return $this->guard === $guard;
    }

    public function isPersisted(): bool
    {
        return $this->id !== null;
    }

    public function equals(self $other): bool
    {
        return $this->id !== null && $this->id === $other->id;
    }

    /**
     * @throws SystemRoleModificationException
     */
    public function guardAgainstSystemRole(): void
    {
        if ($this->isSystem) {
            throw new SystemRoleModificationException();
        }
    }

    private static function assertValidName(string $name): string
    {
        $name = trim($name);

        if ($name === '' || mb_strlen($name) > self::MAX_NAME_LENGTH) {
            throw new InvalidRoleNameException($name);
        }

        return $name;
    }

    private static function slugify(string $name): string
    {
        $slug = mb_strtolower($name);
        $slug = preg_replace('/[^a-z0-9]+/u', '-', $slug) ?? '';

        return trim($slug, '-');
    }
}
