<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Contracts;

use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Enum\Guard;

interface RoleRepositoryInterface
{
    public function save(Role $role): Role;

    /**
     * Role names are unique across all guards.
     */
    public function findByName(string $name): ?Role;

    public function findBySlug(string $slug): ?Role;

    /**
     * Returns the role with this name whatever its guard; the guard and the
     * system flag are only used when the role has to be created.
     */
    public function findOrCreate(string $name, Guard $guard, bool $isSystem = false): Role;

    /**
     * Saves the given role when no role with its name exists yet;
     * otherwise syncs its permissions onto the stored role. Safe to call
     * repeatedly, e.g. when syncing system roles from config.
     */
    public function createOrUpdate(Role $role): Role;

    /**
     * Roles ordered by name. With $user only the roles that admin sees:
     * a super admin — all of them, an admin — all except Super Admin,
     * anyone else — none (they do not manage roles).
     *
     * @return array<int, Role>
     */
    public function allForGuard(?Guard $guard, ?string $search = null, ?Admin $user = null): array;

    public function delete(Role $role): void;
}
