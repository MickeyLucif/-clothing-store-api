<?php

declare(strict_types=1);

namespace Clothing\Users\Application\Action\Admin\Managers;

use Clothing\Users\Application\Input\Admin\Managers\CreateManagerDataDto;
use Clothing\Users\Domain\Contracts\ManagerRepositoryInterface;
use Clothing\Users\Domain\Entity\Manager;
use Clothing\Users\Domain\Exception\InvalidManagerNameException;
use Clothing\Users\Domain\Exception\ManagerEmailAlreadyTakenException;
use Clothing\Users\Domain\Exception\ManagerRoleNotFoundException;
use Clothing\Users\Domain\Exception\SuperAdminAccountProtectedException;
use Clothing\Users\Domain\Policy\AccountAccessPolicy;

final readonly class CreateManagerAction
{
    public function __construct(
        private ManagerRepositoryInterface $managers,
        private AccountAccessPolicy $policy,
    ) {
    }

    /**
     * @throws ManagerRoleNotFoundException
     * @throws SuperAdminAccountProtectedException
     * @throws ManagerEmailAlreadyTakenException
     * @throws InvalidManagerNameException
     */
    public function __invoke(CreateManagerDataDto $context): Manager
    {
        $role = $this->managers->findRoleBySlug($context->role)
            ?? throw new ManagerRoleNotFoundException($context->role);

        $this->policy->assertCanGrant($context->actor, $role);

        if ($this->managers->existsByEmail($context->email)) {
            throw new ManagerEmailAlreadyTakenException();
        }

        return $this->managers->save(Manager::create(
            name: $context->name,
            email: $context->email,
            password: $context->password,
            role: $role,
        ));
    }
}
