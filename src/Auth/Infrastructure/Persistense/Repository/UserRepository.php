<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Repository;

use Clothing\Auth\Domain\Contracts\UserRepositoryInterface;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Entity\User;
use Clothing\Auth\Infrastructure\Persistense\Mapper\RoleMapper;
use Clothing\Auth\Infrastructure\Persistense\Mapper\UserMapper;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentUser;

final class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly UserMapper $mapper,
        private readonly RoleMapper $roleMapper,
    ) {
    }

    public function save(User $user): User
    {
        $model = $this->mapper->toModel($user);
        $model->save();

        return $this->mapper->toDomain($model);
    }

    public function findById(int $id): ?User
    {
        $model = EloquentUser::findById($id);

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $model = EloquentUser::findByEmail($email);

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function assignRole(User $user, Role $role): User
    {
        $model = $this->mapper->toModel($user);
        $model->assignRole($this->roleMapper->toModel($role));

        return $this->mapper->toDomain($model);
    }

    public function markEmailAsVerified(User $user): bool
    {
        $model = $this->mapper->toModel($user);

        return $model->markEmailAsVerified();
    }

    public function sendEmailVerificationNotification(User $user): void
    {
        $model = $this->mapper->toModel($user);
        $model->sendEmailVerificationNotification();
    }
}
