<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure\Controller\Admin;

use App\Http\Controllers\Controller;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;
use Clothing\Users\Application\Action\Admin\Managers\CreateManagerAction;
use Clothing\Users\Application\Action\Admin\Managers\DeleteManagerAction;
use Clothing\Users\Application\Action\Admin\Managers\GetManagersAction;
use Clothing\Users\Application\Action\Admin\Managers\UpdateManagerAction;
use Clothing\Users\Application\Input\Admin\Managers\DeleteManagerDataDto;
use Clothing\Users\Domain\Exception\InvalidManagerNameException;
use Clothing\Users\Domain\Exception\ManagerEmailAlreadyTakenException;
use Clothing\Users\Domain\Exception\ManagerNotFoundException;
use Clothing\Users\Domain\Exception\ManagerRoleNotFoundException;
use Clothing\Users\Domain\Exception\OwnAccountModificationException;
use Clothing\Users\Domain\Exception\SuperAdminAccountProtectedException;
use Clothing\Users\Infrastructure\Persistense\Mapper\ManagerMapper;
use Clothing\Users\Infrastructure\Request\Admin\IndexManagerRequest;
use Clothing\Users\Infrastructure\Request\Admin\StoreManagerRequest;
use Clothing\Users\Infrastructure\Request\Admin\UpdateManagerRequest;
use Clothing\Users\Infrastructure\Resource\Admin\ManagerResource;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin panel accounts. `$admin` is the signed-in admin (the actor).
 */
class ManagerController extends Controller
{
    public function index(IndexManagerRequest $request, GetManagersAction $action): JsonResponse
    {
        $context = $request->toDto();

        $managers = $action($context);

        return new JsonResponse(
            data: ManagerResource::collection($managers),
            status: Response::HTTP_OK,
        );
    }

    public function show(EloquentAdmin $manager, ManagerMapper $mapper): JsonResponse
    {
        return new JsonResponse(
            data: ManagerResource::make($mapper->toDomain($manager)),
            status: Response::HTTP_OK,
        );
    }

    /**
     * @throws ManagerRoleNotFoundException
     * @throws SuperAdminAccountProtectedException
     * @throws ManagerEmailAlreadyTakenException
     * @throws InvalidManagerNameException
     */
    public function store(
        StoreManagerRequest $request,
        CreateManagerAction $action,
        ManagerMapper $mapper,
        #[CurrentUser('admin')] EloquentAdmin $admin,
    ): JsonResponse {
        $context = $request->toDto($mapper->toDomain($admin));

        $created = $action($context);

        return new JsonResponse(
            data: ManagerResource::make($created),
            status: Response::HTTP_CREATED,
        );
    }

    /**
     * @throws ManagerNotFoundException
     * @throws SuperAdminAccountProtectedException
     * @throws OwnAccountModificationException
     * @throws ManagerRoleNotFoundException
     * @throws ManagerEmailAlreadyTakenException
     * @throws InvalidManagerNameException
     */
    public function update(
        EloquentAdmin $manager,
        UpdateManagerRequest $request,
        UpdateManagerAction $action,
        ManagerMapper $mapper,
        #[CurrentUser('admin')] EloquentAdmin $admin,
    ): JsonResponse {
        $context = $request->toDto($mapper->toDomain($admin));

        $context->withManager($mapper->toDomain($manager));

        $updated = $action($context);

        return new JsonResponse(
            data: ManagerResource::make($updated),
            status: Response::HTTP_OK,
        );
    }

    /**
     * @throws OwnAccountModificationException
     * @throws SuperAdminAccountProtectedException
     */
    public function destroy(
        EloquentAdmin $manager,
        DeleteManagerAction $action,
        ManagerMapper $mapper,
        #[CurrentUser('admin')] EloquentAdmin $admin,
    ): JsonResponse {
        $context = DeleteManagerDataDto::from([
            'manager' => $mapper->toDomain($manager),
            'actor' => $mapper->toDomain($admin),
        ]);

        $action($context);

        return new JsonResponse(
            status: Response::HTTP_NO_CONTENT,
        );
    }
}
