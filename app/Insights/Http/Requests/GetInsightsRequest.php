<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests;

use App\Insights\Enums\InsightType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetInsightsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'type' => [
                'sometimes',
                'array',
            ],
            'type.*' => [
                Rule::enum(InsightType::class),
            ],
        ];
    }
}
