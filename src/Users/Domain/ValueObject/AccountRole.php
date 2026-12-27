<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\ValueObject;

use Clothing\Shared\Domain\Enum\DefaultAdminRoleName;

/**
 * A role of the admin panel that an account can hold.
 */
final readonly class AccountRole
{
    public function __construct(
        public string $name,
        public string $slug,
    ) {
    }

    public function isSuperAdmin(): bool
    {
        return $this->name === DefaultAdminRoleName::SUPER_ADMIN->value;
    }

    public function equals(self $other): bool
    {
        return $this->slug === $other->slug;
    }
}
