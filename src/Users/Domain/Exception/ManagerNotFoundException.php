<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Exception;

use Clothing\Shared\Domain\Exception\NotFoundException;
use Override;

final class ManagerNotFoundException extends NotFoundException
{
    public function __construct()
    {
        parent::__construct('Manager not found.');
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ManagerErrorCode::MANAGER_NOT_FOUND->value;
    }
}
