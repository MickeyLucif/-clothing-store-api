<?php

declare(strict_types=1);

namespace Clothing\Shared\Infrastructure\Resource;

use Throwable;

final class ErrorResource
{
    /** @var array{exception: class-string<Throwable>, message: string, file: string, line: int} */
    public array $debug;

    /** @var list<array<string, mixed>> */
    public array $trace;

    public function __construct(
        public readonly int $code,
        public readonly string $message,
        public readonly string $domainError,
    ) {
    }

    public static function make(int $code, string $message, string $domainError): self
    {
        return new self(
            code: $code,
            message: $message,
            domainError: $domainError,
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
