<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Request\Admin;

use Clothing\Product\Application\Input\Admin\CreateProductDataDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('products', 'slug'),
            ],
            'description' => ['required', 'string'],
            'price' => ['required', 'decimal:0,2', 'min:0', 'max:999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ];
    }

    public function toDto(): CreateProductDataDto
    {
        $slug = $this->validated('slug');

        return CreateProductDataDto::from([
            'title' => (string) $this->validated('title'),
            'slug' => is_string($slug) ? $slug : null,
            'description' => (string) $this->validated('description'),
            'price' => (string) $this->validated('price'),
            'stock' => (int) $this->validated('stock'),
        ]);
    }
}
