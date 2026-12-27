<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure\Persistense\Mapper;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Clothing\Users\Domain\Entity\Manager;
use Clothing\Users\Domain\ValueObject\AccountRole;

final class ManagerMapper
{
    public function toDomain(EloquentAdmin $model): Manager
    {
        $roles = $model->relationLoaded('roles')
            ? $model->roles
            : $model->roles()->orderBy('name')->get();

        return Manager::reconstitute(
            id: (int) $model->getKey(),
            name: $model->name,
            email: $model->email,
            password: $model->password,
            roles: $roles
                ->filter(fn (EloquentRole $role): bool => $role->guard_name === Guard::ADMIN->value)
                ->map(fn (EloquentRole $role): AccountRole => $this->toRole($role))
                ->values()
                ->all(),
        );
    }

    public function toRole(EloquentRole $model): AccountRole
    {
        return new AccountRole(
            name: $model->name,
            slug: (string) $model->slug,
        );
    }

    /**
     * Fills the account fields; roles are synced by the repository.
     */
    public function toModel(Manager $manager): EloquentAdmin
    {
        $model = $manager->id() !== null
            ? EloquentAdmin::query()->findOrFail($manager->id())
            : new EloquentAdmin();

        $model->name = $manager->name();
        $model->email = $manager->email();
        // The model's "hashed" cast hashes a new plain password and keeps an
        // already hashed one as is.
        $model->password = $manager->password();

        return $model;
    }
}
