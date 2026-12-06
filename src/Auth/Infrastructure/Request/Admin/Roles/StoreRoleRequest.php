<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Request\Admin\Roles;

use Clothing\Auth\Application\Input\Admin\Roles\CreateRoleDataDto;
use Clothing\Auth\Domain\Enum\Guard;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoleRequest extends FormRequest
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
                Rule::unique('roles', 'name'),
            ],
            'guard' => ['required', Rule::enum(Guard::class)],
        ];
    }

    public function toDto(): CreateRoleDataDto
    {
        return CreateRoleDataDto::from([
            'name' => (string) $this->validated('name'),
            'guard' => Guard::from((string) $this->validated('guard')),
        ]);
    }
}
