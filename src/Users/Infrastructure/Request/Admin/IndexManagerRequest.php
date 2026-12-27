<?php

declare(strict_types=1);

namespace Clothing\Users\Infrastructure\Request\Admin;

use Clothing\Users\Application\Input\Admin\Managers\SearchManagersDataDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexManagerRequest extends FormRequest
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
            'q' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function toDto(): SearchManagersDataDto
    {
        $search = $this->validated('q');

        return SearchManagersDataDto::from([
            'search' => is_string($search) ? trim($search) : null,
        ]);
    }
}
