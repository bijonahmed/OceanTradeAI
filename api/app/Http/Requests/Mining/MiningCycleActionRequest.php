<?php

namespace App\Http\Requests\Mining;

use Illuminate\Foundation\Http\FormRequest;

class MiningCycleActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('api')->check();
    }

    public function rules(): array
    {
        return [
            'cycle_id' => ['required', 'integer', 'exists:mining_cycle_history,id'],
        ];
    }
}
