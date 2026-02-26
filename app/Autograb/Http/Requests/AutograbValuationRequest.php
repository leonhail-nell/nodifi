<?php

declare(strict_types=1);

namespace App\Autograb\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class AutograbValuationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'string'],
            'kms' => ['sometimes', 'integer'],
            'condition_score' => ['sometimes', 'integer', 'between:1,5'],
            'state' => ['sometimes', 'string'],
            'state_for_pricing' => ['sometimes', 'string'],
            'vin' => ['sometimes', 'string'],
            'rego' => ['sometimes', 'string'],
        ];
    }
}
