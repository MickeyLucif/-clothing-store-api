<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure\Persistense\Repository;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentAdmin;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentRole;
use Clothing\Users\Domain\Contracts\ManagerRepositoryInterface;
use Clothing\Users\Domain\Entity\Manager;
use Clothing\Users\Domain\ValueObject\AccountRole;
use Clothing\Users\Infrastructure\Persistense\Mapper\ManagerMapper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Accounts are rows of the `admins` table shared with the Auth module.
 */
final class ManagerRepository implements ManagerRepositoryInterface
{
    public function __construct(
        private readonly ManagerMapper $mapper,
    ) {
    }

    public function save(Manager $manager): Manager
    {
        return DB::transaction(function () use ($manager): Manager {
            $model = $this->mapper->toModel($manager);
            $model->save();

            $slugs = array_map(fn (AccountRole $role): string => $role->slug, $manager->roles());
            $model->roles()->sync($this->roleQuery()->whereIn('slug', $slugs)->pluck('id')->all());
            $model->unsetRelation('roles');

            return $this->mapper->toDomain($model);
        });
    }

    public function findById(int $id): ?Manager
    {
        $model = EloquentAdmin::query()->find($id);

        return $model !== null ? $this->mapper->toDomain($model) : null;
    }

    public function existsByEmail(string $email, ?int $exceptId = null): bool
    {
        return EloquentAdmin::query()
            ->whereRaw('LOWER(email) = ?', [mb_strtolower(trim($email))])
            ->when($exceptId !== null, fn (Builder $query) => $query->whereKeyNot($exceptId))
            ->exists();
    }

    public function all(?string $search = null): array
    {
        $query = EloquentAdmin::query()->with(['roles' => fn ($roles) => $roles->orderBy('name')]);

        if ($search !== null && $search !== '') {
            $pattern = '%'.addcslashes($search, '%_\\').'%';

            $query->where(fn (Builder $query) => $query
                ->where('name', 'ILIKE', $pattern)
                ->orWhere('email', 'ILIKE', $pattern));
        }

        return $query->orderBy('name')
            ->get()
            ->map(fn (EloquentAdmin $model): Manager => $this->mapper->toDomain($model))
            ->all();
    }

    public function delete(Manager $manager): void
    {
        $id = $manager->id();

        if ($id === null) {
            return;
        }

        DB::transaction(function () use ($id): void {
            $model = EloquentAdmin::query()->find($id);

            if ($model === null) {
                return;
            }

            // Role, permission and token rows have no foreign keys to `admins`.
            $model->roles()->detach();
            $model->permissions()->detach();
            $model->tokens()->delete();
            $model->delete();
        });
    }

    public function findRoleBySlug(string $slug): ?AccountRole
    {
        $model = $this->roleQuery()->where('slug', trim($slug))->first();

        return $model !== null ? $this->mapper->toRole($model) : null;
    }

    /**
     * @return Builder<EloquentRole>
     */
    private function roleQuery(): Builder
    {
        return EloquentRole::query()->where('guard_name', Guard::ADMIN->value);
    }
}
