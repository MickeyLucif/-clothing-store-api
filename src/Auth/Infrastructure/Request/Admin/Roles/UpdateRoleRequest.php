<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Request\Admin\Roles;

use Clothing\Auth\Application\Input\Admin\Roles\UpdateRoleDataDto;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Auth\Infrastructure\Persistense\Model\EloquentPermission;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('roles', 'name')->ignore($this->route('role')),
            ],
            'guard' => ['sometimes', Rule::enum(Guard::class)],
            // { "<module>": ["<subject>_<action>", ...] }
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['array'],
            'permissions.*.*' => ['string', 'distinct'],
        ];
    }

    /**
     * Every permission must exist: an unknown one would otherwise be dropped
     * silently and the role saved without it.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                /** @var array<string, array<int, string>> $permissions */
                $permissions = (array) $this->input('permissions', []);

                $names = [];
                foreach ($permissions as $module => $items) {
                    foreach ($items as $item) {
                        $names[] = $module.'.'.$item;
                    }
                }

                $known = EloquentPermission::query()->whereIn('name', $names)->pluck('name')->all();
                $unknown = array_values(array_diff($names, $known));

                if ($unknown !== []) {
                    $validator->errors()->add('permissions', 'Unknown permissions: '.implode(', ', $unknown).'.');
                }
            },
        ];
    }

    public function toDto(Role $role, Admin $admin): UpdateRoleDataDto
    {
        return UpdateRoleDataDto::from([
            'name' => (string) $this->validated('name'),
            // `guard` is optional: when it is not sent, the role keeps its current guard.
            'guard' => $this->has('guard') ? Guard::from((string) $this->validated('guard')) : $role->guard(),
            'permissions' => (array) $this->validated('permissions'),
            'role' => $role,
            'user' => $admin,
        ]);
    }
}
