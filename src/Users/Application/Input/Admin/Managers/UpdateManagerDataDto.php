<?php

declare(strict_types=1);

namespace Clothing\Users\Application\Input\Admin\Managers;

use Clothing\Users\Domain\Entity\Manager;
use Spatie\LaravelData\Dto;

/**
 * Partial update: a null field means "leave unchanged".
 */
class UpdateManagerDataDto extends Dto
{
    public ?string $name;

    public ?string $email;

    public ?string $password;

    /** Slug of the new role. */
    public ?string $role;

    /** The signed-in admin. */
    public Manager $actor;

    public ?Manager $manager = null;

    public function withManager(Manager $manager): void
    {
        $this->manager = $manager;
    }
}
