<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Resource\Customer;

use Clothing\Auth\Application\Port\IssuedToken;

final class TokenResource
{
    public function __construct(
        public readonly string $accessToken,
        public readonly string $tokenType,
        public readonly int $expiresIn,
    ) {
    }

    public static function make(IssuedToken $token): self
    {
        return new self(
            accessToken: $token->accessToken,
            tokenType: 'bearer',
            expiresIn: $token->expiresIn,
        );
    }
}
