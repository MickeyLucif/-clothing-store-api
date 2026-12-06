<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Request\Admin\Auth;

use Clothing\Auth\Application\Input\Admin\Auth\LoginDataDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function toDto(): LoginDataDto
    {
        return LoginDataDto::from($this->validated());
    }
}
