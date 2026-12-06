<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Entity;

use Clothing\Auth\Domain\Exception\Permission\InvalidPermissionNameException;

/**
 * Framework-agnostic domain representation of a permission: a stable,
 * globally unique name with an optional human-readable description.
 * Guard scoping lives on roles, not on permissions.
 */
final class Permission
{
    private function __construct(
        private readonly ?int $id,
        private readonly string $name,
        private ?string $description,
    ) {
    }

    public static function create(string $name, ?string $description = null): self
    {
        return new self(
            id: null,
            name: self::assertValidName($name),
            description: self::normalizeDescription($description),
        );
    }

    public static function reconstitute(int $id, string $name, ?string $description): self
    {
        return new self($id, $name, $description);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function description(): ?string
    {
        return $this->description;
    }

    public function describe(?string $description): void
    {
        $this->description = self::normalizeDescription($description);
    }

    public function equals(self $other): bool
    {
        return $this->id !== null && $this->id === $other->id;
    }

    private static function assertValidName(string $name): string
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidPermissionNameException($name);
        }

        return $name;
    }

    private static function normalizeDescription(?string $description): ?string
    {
        $description = $description !== null ? trim($description) : null;

        return $description === '' ? null : $description;
    }
}
