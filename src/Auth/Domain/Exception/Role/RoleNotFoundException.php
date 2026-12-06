<?php

declare(strict_types=1);

namespace Clothing\Auth\Domain\Exception\Role;

use Clothing\Shared\Domain\Exception\NotFoundException;
use Override;

final class RoleNotFoundException extends NotFoundException
{
    public function __construct(public readonly string $name)
    {
        parent::__construct(
            errorMessage: "The \"{$this->name}\" role does not exist.",
        );
    }

    #[Override]
    public function getDomainErrorCode(): string
    {
        return RoleErrorCode::ROLE_NOT_FOUND->value;
    }

    /** @return array<string, mixed> */
    #[Override]
    public function getPublicContext(): array
    {
        return ['name' => $this->name];
    }
}
