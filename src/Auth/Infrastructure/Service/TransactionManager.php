<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Service;

use Clothing\Auth\Application\Port\TransactionManagerInterface;
use Illuminate\Support\Facades\DB;

final class TransactionManager implements TransactionManagerInterface
{
    /**
     * @template TReturn
     *
     * @param  callable(): TReturn  $callback
     * @return TReturn
     */
    public function run(callable $callback): mixed
    {
        return DB::transaction($callback(...));
    }
}
