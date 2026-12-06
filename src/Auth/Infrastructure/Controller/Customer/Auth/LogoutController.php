<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Customer\Auth;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Customer\Auth\LogoutAction;
use Clothing\Shared\Infrastructure\Resource\MessageResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class LogoutController extends Controller
{
    public function __invoke(LogoutAction $action): JsonResponse
    {
        $action();

        return new JsonResponse(
            data: MessageResource::make('Successfully logged out.'),
            status: Response::HTTP_OK,
        );
    }
}
