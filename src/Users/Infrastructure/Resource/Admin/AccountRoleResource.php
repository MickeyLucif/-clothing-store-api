<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure\Resource\Admin;

use Clothing\Users\Domain\ValueObject\AccountRole;
use JsonSerializable;

final readonly class AccountRoleResource implements JsonSerializable
{
    private function __construct(
        private AccountRole $role,
    ) {
    }

    public static function make(AccountRole $role): self
    {
        return new self($role);
    }

    /**
     * @param  array<int, AccountRole>  $roles
     * @return array<int, self>
     */
    public static function collection(array $roles): array
    {
        return array_map(self::make(...), $roles);
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return [
            'name' => $this->role->name,
            'slug' => $this->role->slug,
        ];
    }
}
