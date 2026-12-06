<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property-read int $id
 * @property string $name
 * @property string|null $description
 */
class EloquentPermission extends Model
{
    protected $table = 'permissions';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'description',
    ];

    /** @return BelongsToMany<EloquentRole, $this> */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(EloquentRole::class, 'role_has_permissions', 'permission_id', 'role_id');
    }
}
