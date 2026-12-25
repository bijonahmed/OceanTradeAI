<?php

namespace App\Http\Requests\Mining;

use Illuminate\Foundation\Http\FormRequest;

class StartMiningCycleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('api')->check();
    }

    public function rules(): array
    {
        return [
            'rental_id' => ['required', 'integer', 'exists:user_mining_rentals,id'],
        ];
    }
}
