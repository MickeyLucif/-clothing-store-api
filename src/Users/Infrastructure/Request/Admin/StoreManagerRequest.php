<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure\Request\Admin;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Users\Application\Input\Admin\Managers\CreateManagerDataDto;
use Clothing\Users\Domain\Entity\Manager;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreManagerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Emails are compared case-insensitively, so store them lower-cased.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,filter', 'max:255', Rule::unique('admins', 'email')],
            'password' => ['required', 'string', 'min:12', 'max:255'],
            'role' => [
                'required', 'string',
                Rule::exists('roles', 'slug')->where('guard_name', Guard::ADMIN->value),
            ],
        ];
    }

    public function toDto(Manager $actor): CreateManagerDataDto
    {
        return CreateManagerDataDto::from([
            'name' => (string) $this->validated('name'),
            'email' => (string) $this->validated('email'),
            'password' => (string) $this->validated('password'),
            'role' => (string) $this->validated('role'),
            'actor' => $actor,
        ]);
    }
}
