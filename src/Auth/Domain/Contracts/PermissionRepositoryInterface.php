<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Contracts;

use Clothing\Auth\Domain\Entity\Permission;

interface PermissionRepositoryInterface
{
    public function save(Permission $permission): Permission;

    public function findByName(string $name): ?Permission;

    /**
     * The description is only used when the permission has to be created;
     * an existing permission is returned unchanged.
     */
    public function findOrCreate(string $name, ?string $description = null): Permission;

    /**
     * Saves the given permission when no permission with its name exists
     * yet; otherwise copies its description onto the stored permission.
     * Safe to call repeatedly, e.g. when syncing from config.
     */
    public function createOrUpdate(Permission $permission): Permission;

    /** @return array<int, Permission> */
    public function all(): array;

    /**
     * @param  array<int, string>  $names
     * @return array<int, Permission>
     */
    public function findManyByNames(array $names): array;
}
