<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Admin;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Admin\Roles\CreateRoleAction;
use Clothing\Auth\Application\Action\Admin\Roles\DeleteRoleAction;
use Clothing\Auth\Application\Action\Admin\Roles\GetRolePermissionsAction;
use Clothing\Auth\Application\Action\Admin\Roles\GetRolesAction;
use Clothing\Auth\Application\Action\Admin\Roles\UpdateRoleAction;
use Clothing\Auth\Domain\Exception\Role\InvalidRoleNameException;
use Clothing\Auth\Domain\Exception\Role\RoleNotFoundException;
use Clothing\Auth\Domain\Exception\Role\SystemRoleModificationException;
use Clothing\Auth\Infrastructure\Persistense\Mapper\AdminMapper;
use Clothing\Auth\Infrastructure\Persistense\Mapper\RoleMapper;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Clothing\Auth\Infrastructure\Request\Admin\Roles\IndexRoleRequest;
use Clothing\Auth\Infrastructure\Request\Admin\Roles\StoreRoleRequest;
use Clothing\Auth\Infrastructure\Request\Admin\Roles\UpdateRoleRequest;
use Clothing\Auth\Infrastructure\Resource\Admin\RoleResource;
use Clothing\Auth\Infrastructure\Service\PermissionService;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class RoleController extends Controller
{
    public function index(
        IndexRoleRequest $request,
        GetRolesAction $action,
        PermissionService $permissionService,
        AdminMapper $adminMapper,
        #[CurrentUser('admin')] EloquentAdmin $admin,
    ): JsonResponse {
        $admin = $adminMapper->toDomain($admin);

        $context = $request->toDto($admin);

        $roles = $action($context);

        return new JsonResponse(
            data: RoleResource::collection($roles, $permissionService),
            status: Response::HTTP_OK,
        );
    }

    /**
     * @throws RoleNotFoundException
     */
    public function show(string $slug, GetRolePermissionsAction $action, PermissionService $permissionService): JsonResponse
    {
        return new JsonResponse(
            data: RoleResource::make($action($slug), $permissionService),
            status: Response::HTTP_OK,
        );
    }

    public function store(StoreRoleRequest $request, CreateRoleAction $action, PermissionService $permissionService): JsonResponse
    {
        $context = $request->toDto();

        $created = $action($context);

        return new JsonResponse(
            data: RoleResource::make($created, $permissionService),
            status: Response::HTTP_CREATED,
        );
    }

    /**
     * @throws RoleNotFoundException
     * @throws SystemRoleModificationException
     * @throws InvalidRoleNameException
     */
    public function update(
        EloquentRole $role,
        UpdateRoleRequest $request,
        UpdateRoleAction $action,
        PermissionService $permissionService,
        RoleMapper $mapper,
        AdminMapper $adminMapper,
        #[CurrentUser('admin')] EloquentAdmin $admin,
    ): JsonResponse {
        $context = $request->toDto($mapper->toDomain($role), $adminMapper->toDomain($admin));

        $updated = $action($context);

        return new JsonResponse(
            data: RoleResource::make($updated, $permissionService),
            status: Response::HTTP_OK,
        );
    }

    public function destroy(EloquentRole $role, DeleteRoleAction $action, RoleMapper $mapper): JsonResponse
    {
        $action($mapper->toDomain($role));

        return new JsonResponse(
            status: Response::HTTP_NO_CONTENT,
        );
    }
}
