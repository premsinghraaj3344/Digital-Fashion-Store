<?php

namespace App\Core\Modules\Product\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['sometimes', 'string', 'min:3', 'max:200'],
            'description' => ['sometimes', 'string', 'min:10'],
            'category'    => ['sometimes', 'string', 'max:100'],
            'base_price'  => ['sometimes', 'numeric', 'min:0'],
            'sale_price'  => ['nullable', 'numeric', 'min:0'],
            'drop_id'     => ['nullable', 'exists:drops,id'],
            'tags'        => ['nullable', 'array'],
            'media'       => ['nullable', 'array'],
            'status'      => ['nullable', 'in:draft,active,inactive'],
        ];
    }
}
