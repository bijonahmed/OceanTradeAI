<?php

namespace App\Http\Requests\Mining;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertMiningMachineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('api')->check();
    }

    /**
     * The admin form sends one JSON "payload" field with the file upload.
     * Decode it and merge the values so normal validation rules can run.
     */
    protected function prepareForValidation(): void
    {
        $payload = $this->input('payload');

        if (is_string($payload) && $payload !== '') {
            $decoded = json_decode($payload, true);
            if (is_array($decoded)) {
                $this->merge($decoded);
            }
        }
    }

    public function rules(): array
    {
        $machineId = $this->input('id');

        $boostRules = function (string $type): array {
            return [
                "boost_configs.$type" => ['required', 'array'],
                "boost_configs.$type.base_percentage" => ['required', 'numeric', 'min:0', 'max:1000'],
                "boost_configs.$type.max_level" => ['required', 'integer', 'min:1', 'max:50'],
                "boost_configs.$type.status" => ['nullable', 'in:0,1'],
                "boost_configs.$type.levels" => ['required', 'array', 'min:1'],
                "boost_configs.$type.levels.*.level" => ['required', 'integer', 'min:1'],
                "boost_configs.$type.levels.*.percentage" => ['required', 'numeric', 'min:0', 'max:1000'],
                "boost_configs.$type.levels.*.token_cost" => ['required', 'numeric', 'min:0'],
            ];
        };

        return array_merge(
            [
                'id' => ['nullable', 'integer', 'exists:mining_machines,id'],
                'name' => [
                    'required', 'string', 'max:255',
                    Rule::unique('mining_machines', 'name')->ignore($machineId),
                ],
                'offer_description' => ['nullable', 'string'],
                'daily_mining_amount' => ['required', 'numeric', 'min:0'],
                'duration_in_hour' => ['required', 'integer', 'min:1', 'max:10000'],
                'status' => ['required', 'in:0,1'],
                'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
                'specifications' => ['nullable', 'array'],
                'specifications.*.label' => ['nullable', 'string', 'max:255'],
                'specifications.*.value' => ['nullable', 'string', 'max:255'],

                'rental_packages' => ['required', 'array', 'min:1', 'max:20'],
                'rental_packages.*.id' => ['nullable', 'integer'],
                'rental_packages.*.package_name' => ['nullable', 'string', 'max:255'],
                'rental_packages.*.duration_days' => ['required', 'integer', 'min:1', 'max:3650', 'distinct'],
                'rental_packages.*.price' => ['required', 'numeric', 'min:0'],
                'rental_packages.*.status' => ['required', 'in:0,1'],
            ],
            $boostRules('duration'),
            $boostRules('power')
        );
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach (['duration', 'power'] as $type) {
                $config = $this->input("boost_configs.$type");
                if (!is_array($config) || empty($config['levels']) || !is_array($config['levels'])) {
                    continue;
                }

                $maxLevel = (int) ($config['max_level'] ?? 10);
                $levels = array_map(fn ($row) => (int) ($row['level'] ?? 0), $config['levels']);
                sort($levels);

                if (count($levels) !== $maxLevel || $levels !== range(1, $maxLevel)) {
                    $validator->errors()->add(
                        "boost_configs.$type.levels",
                        "The $type boost levels must be configured for levels 1 to $maxLevel."
                    );
                }
            }
        });
    }

    public function attributes(): array
    {
        return [
            'daily_mining_amount' => 'daily mining amount',
            'duration_in_hour' => 'duration in hours',
            'rental_packages.*.duration_days' => 'package duration',
            'rental_packages.*.price' => 'package price',
        ];
    }
}
