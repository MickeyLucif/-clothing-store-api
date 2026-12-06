<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Customer\Auth;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Customer\Auth\RegisterAction;
use Clothing\Auth\Infrastructure\Request\Customer\Auth\RegisterRequest;
use Clothing\Auth\Infrastructure\Resource\Customer\UserResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RegisterController extends Controller
{
    /**
     * @throws Throwable
     */
    public function __invoke(RegisterRequest $request, RegisterAction $action): JsonResponse
    {
        $context = $request->toDto();

        $user = $action($context);

        return new JsonResponse(
            data: UserResource::make($user),
            status: Response::HTTP_CREATED,
        );
    }
}
