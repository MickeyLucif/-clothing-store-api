<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Admin;

use App\Http\Controllers\Controller;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Clothing\Auth\Infrastructure\Service\PermissionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PermissionController extends Controller
{
    /** @return array<string, array<int, string>> */
    public function index(Request $request, PermissionService $permissionService): array
    {
        $role = $request->input('role', 'admin');

        $selectedRole = EloquentRole::query()
            ->where('slug', $role)
            ->with('permissions')
            ->first();

        if (! $selectedRole) {
            throw new NotFoundHttpException();
        }

        return $permissionService->mapper(
            $selectedRole->permissions->map(fn (EloquentPermission $permission): string => $permission->name)->all(),
        );
    }
}
