<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure\Resource\Admin;

use Clothing\Users\Domain\Entity\Manager;
use JsonSerializable;

final readonly class ManagerResource implements JsonSerializable
{
    private function __construct(
        private Manager $manager,
    ) {
    }

    public static function make(Manager $manager): self
    {
        return new self($manager);
    }

    /**
     * @param  array<int, Manager>  $managers
     * @return array<int, self>
     */
    public static function collection(array $managers): array
    {
        return array_map(self::make(...), $managers);
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        $role = $this->manager->role();

        return [
            'id' => (int) $this->manager->id(),
            'name' => $this->manager->name(),
            'email' => $this->manager->email(),
            'role' => $role !== null ? AccountRoleResource::make($role) : null,
            'isSuperAdmin' => $this->manager->isSuperAdmin(),
        ];
    }
}
