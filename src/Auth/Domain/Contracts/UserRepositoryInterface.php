<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Contracts;

use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Entity\User;

interface UserRepositoryInterface
{
    public function save(User $user): User;

    public function findById(int $id): ?User;

    public function findByEmail(string $email): ?User;

    public function assignRole(User $user, Role $role): User;

    public function markEmailAsVerified(User $user): bool;

    public function sendEmailVerificationNotification(User $user): void;
}
