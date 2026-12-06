<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Enum;

enum Permission: string
{
    /**
     * @see PermissionGroup::PRODUCTS_MANAGEMENT
     */
    case VIEW_PRODUCTS = 'product.view_products';
    case CREATE_PRODUCTS = 'product.create_products';
    case UPDATE_PRODUCTS = 'product.update_products';
    case DELETE_PRODUCTS = 'product.delete_products';
}
