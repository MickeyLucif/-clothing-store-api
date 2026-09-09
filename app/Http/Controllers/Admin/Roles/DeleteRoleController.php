<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Roles;

use App\Actions\Admin\Roles\DeleteRoleAction;
use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class DeleteRoleController extends Controller
{
    public function __invoke(Role $role, DeleteRoleAction $action): JsonResponse
    {
        $action($role);

        return new JsonResponse(
            status: Response::HTTP_NO_CONTENT,
        );
    }
}
