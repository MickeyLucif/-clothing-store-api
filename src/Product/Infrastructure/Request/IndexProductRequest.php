<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Request;

use Clothing\Product\Application\Input\SearchProductsDataDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexProductRequest extends FormRequest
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

    public function toDto(): SearchProductsDataDto
    {
        return SearchProductsDataDto::from([
            'search' => $this->search(),
        ]);
    }

    public function search(): ?string
    {
        $search = $this->validated('q');

        return is_string($search) ? trim($search) : null;
    }
}
