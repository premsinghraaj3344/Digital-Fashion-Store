<?php

namespace App\Core\Modules\Order\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'shop_id'                    => ['required', 'exists:shops,id'],
            'items'                      => ['required', 'array', 'min:1'],
            'items.*.variant_id'         => ['required', 'exists:product_variants,id'],
            'items.*.quantity'           => ['required', 'integer', 'min:1', 'max:100'],
            'shipping_address'           => ['required', 'array'],
            'shipping_address.name'      => ['required', 'string'],
            'shipping_address.phone'     => ['required', 'string'],
            'shipping_address.address'   => ['required', 'string'],
            'shipping_address.city'      => ['required', 'string'],
            'shipping_address.province'  => ['required', 'string'],
            'billing_address'            => ['nullable', 'array'],
            'notes'                      => ['nullable', 'string', 'max:500'],
            'discount'                   => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
