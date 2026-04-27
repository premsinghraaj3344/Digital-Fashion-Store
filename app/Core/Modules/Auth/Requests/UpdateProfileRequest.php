<?php

namespace App\Core\Modules\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'                  => ['sometimes', 'string', 'min:2', 'max:100'],
            'phone'                 => ['sometimes', 'nullable', 'string', 'max:20'],
            'bio'                   => ['sometimes', 'nullable', 'string', 'max:500'],
            'avatar'                => ['sometimes', 'nullable', 'string', 'url'],
            'password'              => ['sometimes', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'password_confirmation' => ['required_with:password'],
        ];
    }
}
