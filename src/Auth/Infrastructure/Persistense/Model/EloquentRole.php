<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Persistense\Model;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * @property-read int $id
 * @property string $name
 * @property string $slug
 * @property string $guard_name
 * @property bool $is_system
 */
class EloquentRole extends Model
{
    protected $table = 'roles';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'guard_name',
        'slug',
        'is_system',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }

    /** @return BelongsToMany<EloquentPermission, $this> */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(EloquentPermission::class, 'role_has_permissions', 'role_id', 'permission_id');
    }

    /** @param Collection<int, EloquentPermission> $permissions */
    public function syncPermissions(Collection $permissions): void
    {
        $this->permissions()->sync($permissions->modelKeys());
        $this->unsetRelation('permissions');
    }

    /** @return MorphToMany<EloquentUser, $this> */
    public function users(): MorphToMany
    {
        return $this->morphedByMany(EloquentUser::class, 'model', 'model_has_roles', 'role_id', 'model_id');
    }

    /** @return MorphToMany<EloquentAdmin, $this> */
    public function admins(): MorphToMany
    {
        return $this->morphedByMany(EloquentAdmin::class, 'model', 'model_has_roles', 'role_id', 'model_id');
    }
}
