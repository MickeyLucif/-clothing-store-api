<?php

declare(strict_types=1);

namespace Clothing\Users\Application\Action\Admin\Managers;

use Clothing\Users\Application\Input\Admin\Managers\UpdateManagerDataDto;
use Clothing\Users\Domain\Contracts\ManagerRepositoryInterface;
use Clothing\Users\Domain\Entity\Manager;
use Clothing\Users\Domain\Exception\InvalidManagerNameException;
use Clothing\Users\Domain\Exception\ManagerEmailAlreadyTakenException;
use Clothing\Users\Domain\Exception\ManagerNotFoundException;
use Clothing\Users\Domain\Exception\ManagerRoleNotFoundException;
use Clothing\Users\Domain\Exception\OwnAccountModificationException;
use Clothing\Users\Domain\Exception\SuperAdminAccountProtectedException;
use Clothing\Users\Domain\Policy\AccountAccessPolicy;

final readonly class UpdateManagerAction
{
    public function __construct(
        private ManagerRepositoryInterface $managers,
        private AccountAccessPolicy $policy,
    ) {
    }

    /**
     * @throws ManagerNotFoundException
     * @throws SuperAdminAccountProtectedException
     * @throws OwnAccountModificationException
     * @throws ManagerRoleNotFoundException
     * @throws ManagerEmailAlreadyTakenException
     * @throws InvalidManagerNameException
     */
    public function __invoke(UpdateManagerDataDto $context): Manager
    {
        $manager = $context->manager;

        if (!$manager) {
            throw new ManagerNotFoundException();
        }

        $this->policy->assertCanManage($context->actor, $manager);

        if ($context->role !== null) {
            $role = $this->managers->findRoleBySlug($context->role)
                ?? throw new ManagerRoleNotFoundException($context->role);

            $current = $manager->role();

            // Re-sending the current role is not a change, even for yourself.
            if ($current === null || !$current->equals($role) || count($manager->roles()) > 1) {
                $this->policy->assertNotOwnAccount($context->actor, $manager);
                $this->policy->assertCanGrant($context->actor, $role);

                $manager->assignRole($role);
            }
        }

        if ($context->name !== null) {
            $manager->rename($context->name);
        }

        if ($context->email !== null) {
            if ($this->managers->existsByEmail($context->email, $manager->id())) {
                throw new ManagerEmailAlreadyTakenException();
            }

            $manager->changeEmail($context->email);
        }

        if ($context->password !== null) {
            $manager->changePassword($context->password);
        }

        return $this->managers->save($manager);
    }
}
