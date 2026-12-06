<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Service;

use Clothing\Auth\Domain\Enum\Permission;

class PermissionService
{
    /**
     * @param  array<int, string>  $permissionNames
     * @return array<string, array<int, string>>
     */
    public function mapper(array $permissionNames): array
    {
        $roleMap = collect($permissionNames)->map(fn (string $name): array => explode('.', $name));

        $allModules = collect(Permission::cases())->map(function (
            Permission $permission
        ) {
            [$module, $action] = explode('.', $permission->value);

            return $module;
        })->unique()->toArray();

        $modules = [];

        foreach ($allModules as $module) {
            $modules[$module] = [];
        }

        $roleMap->each(function (array $item) use (&$modules) {
            [$module, $permission] = $item;

            if (! isset($modules[$module])) {
                $modules[$module] = [];
            }

            $modules[$module][] = $permission;
        });

        return $modules;
    }
}
