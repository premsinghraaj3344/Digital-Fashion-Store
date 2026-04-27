<?php

namespace App\Core\Modules\Product\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'min:3', 'max:200'],
            'description' => ['required', 'string', 'min:10'],
            'category'    => ['required', 'string', 'max:100'],
            'base_price'  => ['required', 'numeric', 'min:0'],
            'sale_price'  => ['nullable', 'numeric', 'min:0', 'lt:base_price'],
            'drop_id'     => ['nullable', 'exists:drops,id'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['string', 'max:50'],
            'media'       => ['nullable', 'array'],
            'status'      => ['nullable', 'in:draft,active,inactive'],
        ];
    }
}
