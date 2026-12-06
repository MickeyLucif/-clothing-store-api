<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Customer\Auth;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Customer\Auth\ResendEmailVerificationAction;
use Clothing\Auth\Infrastructure\Request\Customer\Auth\ResendEmailVerificationRequest;
use Clothing\Shared\Infrastructure\Resource\MessageResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResendEmailVerificationController extends Controller
{
    public function __invoke(
        ResendEmailVerificationRequest $request,
        ResendEmailVerificationAction $action,
    ): JsonResponse {
        $context = $request->toDto();

        $action($context);

        return new JsonResponse(
            data: MessageResource::make(
                'If the account exists and is not verified, a verification link has been sent',
            ),
            status: Response::HTTP_OK,
        );
    }
}
