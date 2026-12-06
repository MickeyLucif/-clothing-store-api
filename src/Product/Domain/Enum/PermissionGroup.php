<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Enum;

enum PermissionGroup: string
{
    case PRODUCTS_MANAGEMENT = 'product.products_management';
    case CATEGORIES_MANAGEMENT = 'product.categories_management';
}
