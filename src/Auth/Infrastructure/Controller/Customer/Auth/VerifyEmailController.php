<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Controller\Customer\Auth;

use App\Http\Controllers\Controller;
use Clothing\Auth\Application\Action\Customer\Auth\VerifyEmailAction;
use Clothing\Auth\Application\Input\Customer\Auth\VerifyEmailDataDto;
use Clothing\Auth\Domain\Exception\Auth\InvalidEmailVerificationException;
use Clothing\Auth\Domain\Exception\Auth\UserNotFoundException;
use Clothing\Shared\Infrastructure\Resource\MessageResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class VerifyEmailController extends Controller
{
    /**
     * @throws InvalidEmailVerificationException
     * @throws UserNotFoundException
     */
    public function __invoke(int $id, string $hash, VerifyEmailAction $action): JsonResponse
    {
        $context = VerifyEmailDataDto::from([
            'userId' => $id,
            'hash' => $hash,
        ]);

        $verified = $action($context);

        return new JsonResponse(
            data: MessageResource::make(
                $verified ? 'Email successfully verified' : 'Email already verified',
            ),
            status: Response::HTTP_OK,
        );
    }
}
