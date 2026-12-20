<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Admin;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Admin\Roles\GetRolePermissionsAction;
use Clothing\Auth\Domain\Exception\Role\RoleNotFoundException;
use Clothing\Auth\Infrastructure\Service\PermissionService;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * @return array{available: array<string, array<int, string>>, granted: array<string, array<int, string>>}
     *
     * @throws RoleNotFoundException
     */
    public function index(Request $request, PermissionService $permissionService, GetRolePermissionsAction $action): array
    {
        $permission = $action($request->input('role', 'admin'));

        return [
            'available' => $permissionService->mapper($permission['available']),
            'granted' => $permissionService->mapper($permission['granted']),
        ];
    }
}
