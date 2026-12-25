<?php

namespace App\Http\Requests\Mining;

use Illuminate\Foundation\Http\FormRequest;

class UpgradeMiningBoostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('api')->check();
    }

    public function rules(): array
    {
        return [
            'rental_id' => ['required', 'integer', 'exists:user_mining_rentals,id'],
            'boost_type' => ['required', 'in:duration,power'],
            'request_id' => ['nullable', 'string', 'max:100'],
        ];
    }
}
