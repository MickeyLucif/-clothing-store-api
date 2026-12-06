<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Port;

/**
 * Access token handed back to the client after a successful login.
 */
final readonly class IssuedToken
{
    public function __construct(
        public string $accessToken,
        public int $expiresIn,
    ) {
    }
}
