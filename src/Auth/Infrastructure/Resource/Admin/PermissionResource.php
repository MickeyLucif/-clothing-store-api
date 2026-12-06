<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Resource\Admin;

use Clothing\Auth\Domain\Entity\Permission;

final class PermissionResource
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $description,
    ) {
    }

    public static function make(Permission $permission): self
    {
        return new self(
            id: (int) $permission->id(),
            name: $permission->name(),
            description: $permission->description(),
        );
    }
}
