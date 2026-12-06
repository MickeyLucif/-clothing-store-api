<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Customer\Auth;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Customer\Auth\LoginAction;
use Clothing\Auth\Domain\Exception\Auth\AuthenticatedAccountUnavailableException;
use Clothing\Auth\Domain\Exception\Auth\EmailNotVerifiedException;
use Clothing\Auth\Domain\Exception\Auth\InvalidCredentialsException;
use Clothing\Auth\Infrastructure\Request\Customer\Auth\LoginRequest;
use Clothing\Auth\Infrastructure\Resource\Customer\TokenResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    /**
     * @throws AuthenticatedAccountUnavailableException
     * @throws EmailNotVerifiedException
     * @throws InvalidCredentialsException
     */
    public function __invoke(LoginRequest $request, LoginAction $action): JsonResponse
    {
        $context = $request->toDto();

        $token = $action($context);

        return new JsonResponse(
            data: TokenResource::make($token),
            status: Response::HTTP_OK,
        );
    }
}
