<?php

declare(strict_types=1);

namespace Clothing\Users\Application\Action\Admin\Managers;

use Clothing\Users\Application\Input\Admin\Managers\DeleteManagerDataDto;
use Clothing\Users\Domain\Contracts\ManagerRepositoryInterface;
use Clothing\Users\Domain\Exception\OwnAccountModificationException;
use Clothing\Users\Domain\Exception\SuperAdminAccountProtectedException;
use Clothing\Users\Domain\Policy\AccountAccessPolicy;

final readonly class DeleteManagerAction
{
    public function __construct(
        private ManagerRepositoryInterface $managers,
        private AccountAccessPolicy $policy,
    ) {
    }

    /**
     * @throws OwnAccountModificationException
     * @throws SuperAdminAccountProtectedException
     */
    public function __invoke(DeleteManagerDataDto $context): void
    {
        $this->policy->assertNotOwnAccount($context->actor, $context->manager);
        $this->policy->assertCanManage($context->actor, $context->manager);

        $this->managers->delete($context->manager);
    }
}
