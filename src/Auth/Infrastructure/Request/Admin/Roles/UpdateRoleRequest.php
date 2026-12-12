<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Request\Admin\Roles;

use Clothing\Auth\Application\Input\Admin\Roles\UpdateRoleDataDto;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Entity\Role;
use Clothing\Auth\Domain\Enum\Guard;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'permissions' => ['nullable', 'array'],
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
