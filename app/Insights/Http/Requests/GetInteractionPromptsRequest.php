<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests;

use App\Insights\Enums\Insight;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetInteractionPromptsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'insight' => [
                'required',
                Rule::enum(Insight::class),
            ],
        ];
    }
}
