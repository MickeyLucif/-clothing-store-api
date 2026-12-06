<?php

declare(strict_types=1);

namespace Clothing\Shared\Domain\Exception;

abstract class NotFoundException extends DomainException
{
    public function __construct(
        string $errorMessage = '',
    ) {
        parent::__construct($errorMessage, 404);
    }
}
