<?php

namespace App\Http\Requests\Mining;

use Illuminate\Foundation\Http\FormRequest;

class RentMiningPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('api')->check();
    }

    public function rules(): array
    {
        return [
            'mining_rental_package_id' => ['required', 'integer', 'exists:mining_rental_packages,id'],
            'request_id' => ['nullable', 'string', 'max:100'],
        ];
    }
}
