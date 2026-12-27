<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Exception;

use Clothing\Shared\Domain\Exception\NotFoundException;
use Override;

final class ManagerRoleNotFoundException extends NotFoundException
{
    public function __construct(public readonly string $slug)
    {
        parent::__construct('Role not found.');
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return ManagerErrorCode::MANAGER_ROLE_NOT_FOUND->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['role' => $this->slug];
    }
}
