<?php

declare(strict_types=1);

namespace Clothing\Users\Application\Input\Admin\Managers;

use Clothing\Users\Domain\Entity\Manager;
use Spatie\LaravelData\Dto;

class DeleteManagerDataDto extends Dto
{
    public Manager $manager;

    /** The signed-in admin. */
    public Manager $actor;
}
