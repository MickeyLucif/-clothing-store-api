<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Request\Admin\Roles;

use Clothing\Auth\Application\Input\Admin\Roles\GetRolesDataDto;
use Clothing\Auth\Domain\Entity\Admin;
use Clothing\Auth\Domain\Enum\Guard;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexRoleRequest extends FormRequest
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
            'guard' => ['nullable', Rule::enum(Guard::class)],
        ];
    }

    public function toDto(Admin $admin): GetRolesDataDto
    {
        return GetRolesDataDto::from([
            'guard' => $this->guard(),
            'search' => $this->seacrhByName(),
            'user' => $admin,
        ]);
    }

    public function seacrhByName(): ?string
    {
        return $this->input('q');
    }

    public function guard(): ?Guard
    {
        $guard = $this->validated('guard');

        return is_string($guard) ? Guard::from($guard) : null;
    }
}
