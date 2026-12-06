<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Persistense\Model;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $price
 * @property int $stock
 * @property bool $is_published
 */
class EloquentProduct extends Model
{
    protected $table = 'products';

    /** @var list<string> */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'stock',
        'is_published',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
