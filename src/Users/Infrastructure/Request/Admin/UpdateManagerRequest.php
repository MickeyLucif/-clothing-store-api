<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure\Request\Admin;

use Clothing\Auth\Domain\Enum\Guard;
use Clothing\Users\Application\Input\Admin\Managers\UpdateManagerDataDto;
use Clothing\Users\Domain\Entity\Manager;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateManagerRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes', 'required', 'string', 'email:rfc,filter', 'max:255',
                Rule::unique('admins', 'email')->ignore($this->route('manager')),
            ],
            'password' => ['sometimes', 'required', 'string', 'min:12', 'max:255'],
            'role' => [
                'sometimes', 'required', 'string',
                Rule::exists('roles', 'slug')->where('guard_name', Guard::ADMIN->value),
            ],
        ];
    }

    public function toDto(Manager $actor): UpdateManagerDataDto
    {
        $data = $this->validated();

        return UpdateManagerDataDto::from([
            'name' => isset($data['name']) ? (string) $data['name'] : null,
            'email' => isset($data['email']) ? (string) $data['email'] : null,
            'password' => isset($data['password']) ? (string) $data['password'] : null,
            'role' => isset($data['role']) ? (string) $data['role'] : null,
            'actor' => $actor,
        ]);
    }
}
