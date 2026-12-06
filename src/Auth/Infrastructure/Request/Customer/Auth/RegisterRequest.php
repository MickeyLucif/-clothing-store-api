<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Request\Customer\Auth;

use Clothing\Auth\Application\Input\Customer\Auth\RegisterDataDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function toDto(): RegisterDataDto
    {
        return RegisterDataDto::from($this->validated());
    }
}
