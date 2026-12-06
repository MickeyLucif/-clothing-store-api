<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Admin;

use Clothing\Shared\Domain\Exception\NotFoundException;
use Override;

final class AdminNotFoundException extends NotFoundException
{
    public function __construct()
    {
        parent::__construct(
            errorMessage: 'Admin not found.',
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return AdminErrorCode::ADMIN_NOT_FOUND->value;
    }
}
