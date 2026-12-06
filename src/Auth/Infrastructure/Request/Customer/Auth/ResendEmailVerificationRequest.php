<?php

declare(strict_types=1);

namespace Clothing\Auth\Infrastructure\Request\Customer\Auth;

use Clothing\Auth\Application\Input\Customer\Auth\ResendEmailVerificationDataDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ResendEmailVerificationRequest extends FormRequest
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
            'email' => ['required', 'string', 'email'],
        ];
    }

    public function toDto(): ResendEmailVerificationDataDto
    {
        return ResendEmailVerificationDataDto::from([
            'email' => $this->email(),
        ]);
    }

    public function email(): string
    {
        return (string) $this->validated('email');
    }
}
