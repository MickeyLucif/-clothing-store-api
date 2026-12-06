<?php

declare(strict_types=1);

namespace Clothing\Shared\Domain\Exception;

use Exception;

abstract class DomainException extends Exception
{
    public readonly string $errorCode;

    public function __construct(
        public readonly string $errorMessage,
        public readonly int $statusCode = 400,
    ) {
        $this->errorCode = $this->getDomainErrorCode();

        parent::__construct($errorMessage, $statusCode);
    }

    public function getDomainErrorCode(): string
    {
        return $this->errorCode;
    }

    /** @return array<string, mixed> */
    public function getPublicContext(): array
    {
        return [];
    }
}
