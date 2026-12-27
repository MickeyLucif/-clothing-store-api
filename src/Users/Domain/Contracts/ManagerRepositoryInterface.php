<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Contracts;

use Clothing\Users\Domain\Entity\Manager;
use Clothing\Users\Domain\ValueObject\AccountRole;

interface ManagerRepositoryInterface
{
    /**
     * Saves the account and syncs its roles.
     */
    public function save(Manager $manager): Manager;

    public function findById(int $id): ?Manager;

    /**
     * Whether any admin account already uses this email.
     */
    public function existsByEmail(string $email, ?int $exceptId = null): bool;

    /** @return array<int, Manager> */
    public function all(?string $search = null): array;

    public function delete(Manager $manager): void;

    public function findRoleBySlug(string $slug): ?AccountRole;
}
