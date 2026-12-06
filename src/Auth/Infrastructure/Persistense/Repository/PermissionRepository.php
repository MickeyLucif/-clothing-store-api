<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Repository;

use Clothing\Auth\Domain\Contracts\PermissionRepositoryInterface;
use Clothing\Auth\Domain\Entity\Permission;
use Clothing\Auth\Infrastructure\Persistense\Mapper\PermissionMapper;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;

final class PermissionRepository implements PermissionRepositoryInterface
{
    public function __construct(
        private readonly PermissionMapper $mapper,
    ) {
    }

    public function save(Permission $permission): Permission
    {
        $model = $this->mapper->toModel($permission);
        $model->save();

        return $this->mapper->toDomain($model);
    }

    public function findByName(string $name): ?Permission
    {
        $model = EloquentPermission::query()
            ->where('name', trim($name))
            ->first();

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function findOrCreate(string $name, ?string $description = null): Permission
    {
        return $this->findByName($name)
            ?? $this->save(Permission::create($name, $description));
    }

    public function createOrUpdate(Permission $permission): Permission
    {
        $existing = $this->findByName($permission->name());

        if ($existing === null) {
            return $this->save($permission);
        }

        $existing->describe($permission->description());

        return $this->save($existing);
    }

    public function all(): array
    {
        return EloquentPermission::query()
            ->orderBy('name')
            ->get()
            ->map(fn (EloquentPermission $model): Permission => $this->mapper->toDomain($model))
            ->all();
    }

    public function findManyByNames(array $names): array
    {
        return EloquentPermission::query()
            ->whereIn('name', $names)
            ->get()
            ->map(fn (EloquentPermission $model): Permission => $this->mapper->toDomain($model))
            ->all();
    }
}
