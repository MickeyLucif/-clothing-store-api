<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Roles;

use App\Actions\Admin\Roles\UpdateRoleAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Roles\UpdateRoleRequest;
use App\Http\Resources\Admin\RoleResource;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class UpdateRoleController extends Controller
{
    public function __invoke(Role $role, UpdateRoleRequest $request, UpdateRoleAction $action): JsonResponse
    {
        return new JsonResponse(
            data: RoleResource::make($action($role, $request->toDto())),
            status: Response::HTTP_OK,
        );
    }
}
