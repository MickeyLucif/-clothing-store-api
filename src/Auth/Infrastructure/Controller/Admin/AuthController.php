<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Admin;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Admin\Auth\GetAuthenticatedAccountAction;
use Clothing\Auth\Application\Action\Admin\Auth\LoginAction;
use Clothing\Auth\Application\Action\Admin\Auth\LogoutAction;
use Clothing\Auth\Domain\Exception\Auth\AuthenticatedAccountUnavailableException;
use Clothing\Auth\Domain\Exception\Auth\InvalidCredentialsException;
use Clothing\Auth\Domain\Exception\Auth\UnauthenticatedException;
use Clothing\Auth\Infrastructure\Request\Admin\Auth\LoginRequest;
use Clothing\Auth\Infrastructure\Resource\Admin\AdminResource;
use Clothing\Auth\Infrastructure\Resource\Customer\TokenResource;
use Clothing\Auth\Infrastructure\Service\PermissionService;
use Clothing\Shared\Infrastructure\Resource\MessageResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    /**
     * @throws AuthenticatedAccountUnavailableException
     * @throws InvalidCredentialsException
     */
    public function login(LoginRequest $request, LoginAction $action): JsonResponse
    {
        $context = $request->toDto();

        $token = $action($context);

        return new JsonResponse(
            data: TokenResource::make($token),
            status: Response::HTTP_OK,
        );
    }

    public function logout(LogoutAction $action): JsonResponse
    {
        $action();

        return new JsonResponse(
            data: MessageResource::make('Successfully logged out.'),
            status: Response::HTTP_OK,
        );
    }

    /**
     * @throws UnauthenticatedException
     */
    public function account(GetAuthenticatedAccountAction $action, PermissionService $service): JsonResponse
    {
        return new JsonResponse(
            data: AdminResource::make($action(), $service),
            status: Response::HTTP_OK,
        );
    }
}
