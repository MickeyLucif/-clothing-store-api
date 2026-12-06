<?php

declare(strict_types=1);

namespace Clothing\Shared\Infrastructure\Resource;

use Clothing\Auth\Domain\Exception\Auth\Constants\Http\HttpErrorCode;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class ValidationErrorResource
{
    /** @var array{exception: class-string<Throwable>, message: string, file: string, line: int} */
    public array $debug;

    /** @var list<array<string, mixed>> */
    public array $trace;

    /** @param array<string, list<string>> $errors */
    public function __construct(
        public readonly int $code,
        public readonly string $message,
        public readonly string $domainError,
        public readonly array $errors,
    ) {
    }

    /** @param array<string, list<string>> $errors */
    public static function make(string $message, array $errors): self
    {
        return new self(
            code: Response::HTTP_UNPROCESSABLE_ENTITY,
            message: $message,
            domainError: HttpErrorCode::VALIDATION_FAILED,
            errors: $errors,
        );
    }

    public function withDebug(Throwable $exception): void
    {
        if (config('app.debug') !== true) {
            return;
        }

        $this->debug = [
            'exception' => $exception::class,
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ];
        $this->trace = array_map(
            static fn (array $frame): array => array_intersect_key($frame, array_flip([
                'file', 'line', 'class', 'type', 'function',
            ])),
            $exception->getTrace(),
        );
    }
}
