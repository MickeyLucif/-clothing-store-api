<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Entity;

use Clothing\Users\Domain\Exception\InvalidManagerNameException;
use Clothing\Users\Domain\ValueObject\AccountRole;

/**
 * An admin panel account (admin, manager, ...) managed through the API.
 * The API gives an account exactly one role; older accounts may hold more.
 * Password hashing stays on the persistence model, like for Auth's Admin.
 */
final class Manager
{
    private const int MAX_NAME_LENGTH = 255;

    /**
     * @param  array<int, AccountRole>  $roles
     */
    private function __construct(
        private readonly ?int $id,
        private string $name,
        private string $email,
        private string $password,
        private array $roles,
    ) {
    }

    /**
     * @throws InvalidManagerNameException
     */
    public static function create(string $name, string $email, string $password, AccountRole $role): self
    {
        return new self(
            id: null,
            name: self::assertValidName($name),
            email: self::normalizeEmail($email),
            password: $password,
            roles: [$role],
        );
    }

    /**
     * @param  array<int, AccountRole>  $roles
     */
    public static function reconstitute(int $id, string $name, string $email, string $password, array $roles): self
    {
        return new self($id, $name, $email, $password, $roles);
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

    /** @return array<int, AccountRole> */
    public function roles(): array
    {
        return $this->roles;
    }

    public function role(): ?AccountRole
    {
        return $this->roles[0] ?? null;
    }

    public function isSuperAdmin(): bool
    {
        foreach ($this->roles as $role) {
            if ($role->isSuperAdmin()) {
                return true;
            }
        }

        return false;
    }

    public function equals(self $other): bool
    {
        return $this->id !== null && $this->id === $other->id;
    }

    /**
     * @throws InvalidManagerNameException
     */
    public function rename(string $name): void
    {
        $this->name = self::assertValidName($name);
    }

    public function changeEmail(string $email): void
    {
        $this->email = self::normalizeEmail($email);
    }

    public function changePassword(string $password): void
    {
        $this->password = $password;
    }

    /**
     * Replaces all roles of the account with the given one.
     */
    public function assignRole(AccountRole $role): void
    {
        $this->roles = [$role];
    }

    private static function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }

    /**
     * @throws InvalidManagerNameException
     */
    private static function assertValidName(string $name): string
    {
        $name = trim($name);

        if ($name === '' || mb_strlen($name) > self::MAX_NAME_LENGTH) {
            throw new InvalidManagerNameException($name);
        }

        return $name;
    }
}
