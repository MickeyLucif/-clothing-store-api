<?php

declare(strict_types=1);

namespace Clothing\Shared\Infrastructure\Service;

use Clothing\Auth\Domain\Exception\Auth\Constants\Http\HttpErrorCode;
use Clothing\Shared\Domain\Exception\DomainException;
use Clothing\Shared\Infrastructure\Resource\ErrorResource;
use Clothing\Shared\Infrastructure\Resource\ValidationErrorResource;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\GoneHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotAcceptableHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\HttpKernel\Exception\UnsupportedMediaTypeHttpException;
use Throwable;

final class ExceptionRenderer
{
    public function __invoke(Throwable $exception): JsonResponse
    {
        if ($exception instanceof DomainException) {
            return $this->domainError($exception);
        }

        return match (true) {
            $exception instanceof ValidationException => $this->validationError($exception),
            $exception instanceof AuthenticationException => $this->authenticationError($exception),
            $exception instanceof BadRequestHttpException => $this->badRequestError($exception),
            $exception instanceof UnauthorizedHttpException => $this->unauthorizedError($exception),
            $exception instanceof AccessDeniedHttpException => $this->accessDeniedError($exception),
            $exception instanceof NotFoundHttpException => $this->notFoundError($exception),
            $exception instanceof MethodNotAllowedHttpException => $this->methodNotAllowedError($exception),
            $exception instanceof NotAcceptableHttpException => $this->notAcceptableError($exception),
            $exception instanceof ConflictHttpException => $this->conflictError($exception),
            $exception instanceof GoneHttpException => $this->goneError($exception),
            $exception instanceof UnsupportedMediaTypeHttpException => $this->unsupportedMediaTypeError($exception),
            $exception instanceof UnprocessableEntityHttpException => $this->unprocessableEntityError($exception),
            $exception instanceof TooManyRequestsHttpException => $this->tooManyRequestsError($exception),
            $exception instanceof ServiceUnavailableHttpException => $this->serviceUnavailableError($exception),
            $exception instanceof HttpExceptionInterface => $this->httpError($exception),
            default => $this->serverError($exception),
        };
    }

    private function validationError(ValidationException $exception): JsonResponse
    {
        $data = ValidationErrorResource::make($exception->getMessage(), $exception->errors());
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_UNPROCESSABLE_ENTITY,
        );
    }

    private function badRequestError(BadRequestHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_BAD_REQUEST,
            'Bad request.',
            HttpErrorCode::HTTP_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_BAD_REQUEST,
            headers: $exception->getHeaders(),
        );
    }

    private function unauthorizedError(UnauthorizedHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_UNAUTHORIZED,
            'Unauthenticated.',
            HttpErrorCode::UNAUTHENTICATED,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_UNAUTHORIZED,
            headers: $exception->getHeaders(),
        );
    }

    private function accessDeniedError(AccessDeniedHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_FORBIDDEN,
            'Forbidden.',
            HttpErrorCode::FORBIDDEN,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_FORBIDDEN,
            headers: $exception->getHeaders(),
        );
    }

    private function notFoundError(NotFoundHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_NOT_FOUND,
            'Not found.',
            HttpErrorCode::NOT_FOUND,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_NOT_FOUND,
            headers: $exception->getHeaders(),
        );
    }

    private function methodNotAllowedError(MethodNotAllowedHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_METHOD_NOT_ALLOWED,
            'Method not allowed.',
            HttpErrorCode::METHOD_NOT_ALLOWED,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_METHOD_NOT_ALLOWED,
            headers: $exception->getHeaders(),
        );
    }

    private function notAcceptableError(NotAcceptableHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_NOT_ACCEPTABLE,
            'Not acceptable.',
            HttpErrorCode::HTTP_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_NOT_ACCEPTABLE,
            headers: $exception->getHeaders(),
        );
    }

    private function conflictError(ConflictHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_CONFLICT,
            'Conflict.',
            HttpErrorCode::HTTP_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_CONFLICT,
            headers: $exception->getHeaders(),
        );
    }

    private function goneError(GoneHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_GONE,
            'Gone.',
            HttpErrorCode::HTTP_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_GONE,
            headers: $exception->getHeaders(),
        );
    }

    private function unsupportedMediaTypeError(UnsupportedMediaTypeHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_UNSUPPORTED_MEDIA_TYPE,
            'Unsupported media type.',
            HttpErrorCode::HTTP_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_UNSUPPORTED_MEDIA_TYPE,
            headers: $exception->getHeaders(),
        );
    }

    private function unprocessableEntityError(UnprocessableEntityHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Unprocessable entity.',
            HttpErrorCode::HTTP_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_UNPROCESSABLE_ENTITY,
            headers: $exception->getHeaders(),
        );
    }

    private function tooManyRequestsError(TooManyRequestsHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_TOO_MANY_REQUESTS,
            'Too many requests.',
            HttpErrorCode::TOO_MANY_REQUESTS,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_TOO_MANY_REQUESTS,
            headers: $exception->getHeaders(),
        );
    }

    private function serviceUnavailableError(ServiceUnavailableHttpException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_SERVICE_UNAVAILABLE,
            'Service unavailable.',
            HttpErrorCode::SERVER_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_SERVICE_UNAVAILABLE,
            headers: $exception->getHeaders(),
        );
    }

    private function httpError(HttpExceptionInterface $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_INTERNAL_SERVER_ERROR,
            'Server error.',
            HttpErrorCode::SERVER_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_INTERNAL_SERVER_ERROR,
            headers: $exception->getHeaders(),
        );
    }

    private function serverError(Throwable $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_INTERNAL_SERVER_ERROR,
            config('app.debug') === true ? $exception->getMessage() : 'Server error.',
            HttpErrorCode::SERVER_ERROR,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }

    public function domainError(DomainException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            $exception->statusCode,
            $exception->errorMessage,
            $exception->errorCode,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: $exception->statusCode,
        );
    }

    private function authenticationError(AuthenticationException $exception): JsonResponse
    {
        $data = ErrorResource::make(
            Response::HTTP_UNAUTHORIZED,
            'Unauthenticated.',
            HttpErrorCode::UNAUTHENTICATED,
        );
        $data->withDebug($exception);

        return new JsonResponse(
            data: $data,
            status: Response::HTTP_UNAUTHORIZED,
        );
    }
}
