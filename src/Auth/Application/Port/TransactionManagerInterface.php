<?php

declare(strict_types=1);

namespace Clothing\Auth\Application\Port;

interface TransactionManagerInterface
{
    /**
     * @template TReturn
     *
     * @param  callable(): TReturn  $callback
     * @return TReturn
     */
    public function run(callable $callback): mixed;
}
