<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Contracts;

use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Role;

interface AdminRepositoryInterface
{
    public function save(Admin $admin): Admin;

    public function findById(int $id): ?Admin;

    public function assignRole(Admin $admin, Role $role): Admin;
}
