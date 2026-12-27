<?php

declare(strict_types=1);

namespace Clothing\Product\Domain\Enum;

enum Permission: string
{
    /**
     * @see PermissionGroup::PRODUCTS_MANAGEMENT
     */
    case VIEW_PRODUCTS = 'product.products_view';
    case CREATE_PRODUCTS = 'product.products_create';
    case UPDATE_PRODUCTS = 'product.products_update';
    case DELETE_PRODUCTS = 'product.products_delete';
}
