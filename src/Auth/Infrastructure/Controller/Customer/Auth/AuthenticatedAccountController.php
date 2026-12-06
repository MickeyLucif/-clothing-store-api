<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Customer\Auth;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Customer\Auth\GetAuthenticatedAccountAction;
use Clothing\Auth\Domain\Exception\Auth\UnauthenticatedException;
use Clothing\Auth\Infrastructure\Resource\Customer\UserResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AuthenticatedAccountController extends Controller
{
    /**
     * @throws UnauthenticatedException
     */
    public function __invoke(GetAuthenticatedAccountAction $action): JsonResponse
    {
        return new JsonResponse(
            data: UserResource::make($action()),
            status: Response::HTTP_OK,
        );
    }
}
