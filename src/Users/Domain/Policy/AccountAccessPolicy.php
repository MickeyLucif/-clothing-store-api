<?php

declare(strict_types=1);

namespace Clothing\Users\Domain\Policy;

use Clothing\Users\Domain\Entity\Manager;
use Clothing\Users\Domain\Exception\OwnAccountModificationException;
use Clothing\Users\Domain\Exception\SuperAdminAccountProtectedException;
use Clothing\Users\Domain\ValueObject\AccountRole;

/**
 * What the signed-in admin (actor) may do with admin panel accounts.
 */
final class AccountAccessPolicy
{
    public function canGrant(Manager $actor, AccountRole $role): bool
    {
        return !$role->isSuperAdmin() || $actor->isSuperAdmin();
    }

    /**
     * @throws SuperAdminAccountProtectedException
     */
    public function assertCanGrant(Manager $actor, AccountRole $role): void
    {
        if (!$this->canGrant($actor, $role)) {
            throw new SuperAdminAccountProtectedException();
        }
    }

    /**
     * @throws SuperAdminAccountProtectedException
     */
    public function assertCanManage(Manager $actor, Manager $account): void
    {
        if ($account->isSuperAdmin() && !$actor->isSuperAdmin()) {
            throw new SuperAdminAccountProtectedException();
        }
    }

    /**
     * @throws OwnAccountModificationException
     */
    public function assertNotOwnAccount(Manager $actor, Manager $account): void
    {
        if ($actor->equals($account)) {
            throw new OwnAccountModificationException();
        }
    }
}
