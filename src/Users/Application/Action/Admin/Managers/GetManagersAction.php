<?php

declare(strict_types=1);

namespace Clothing\Users\Application\Action\Admin\Managers;

use Clothing\Users\Application\Input\Admin\Managers\SearchManagersDataDto;
use Clothing\Users\Domain\Contracts\ManagerRepositoryInterface;
use Clothing\Users\Domain\Entity\Manager;

final readonly class GetManagersAction
{
    public function __construct(
        private ManagerRepositoryInterface $managers,
    ) {
    }

    /** @return array<int, Manager> */
    public function __invoke(SearchManagersDataDto $context): array
    {
        return $this->managers->all($context->search);
    }
}
