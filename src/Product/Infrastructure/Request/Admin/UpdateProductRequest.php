<?php

declare(strict_types=1);

namespace Clothing\Product\Infrastructure\Request\Admin;

use Clothing\Product\Application\Input\Admin\UpdateProductDataDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'price' => ['sometimes', 'required', 'decimal:0,2', 'min:0', 'max:999999.99'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0', 'max:2147483647'],
        ];
    }

    public function toDto(): UpdateProductDataDto
    {
        $data = $this->validated();

        return UpdateProductDataDto::from([
            'title' => isset($data['title']) ? (string) $data['title'] : null,
            'description' => isset($data['description']) ? (string) $data['description'] : null,
            'price' => isset($data['price']) ? (string) $data['price'] : null,
            'stock' => isset($data['stock']) ? (int) $data['stock'] : null,
        ]);
    }
}
