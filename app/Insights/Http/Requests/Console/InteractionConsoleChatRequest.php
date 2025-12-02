<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests\Console;

use App\Models\Application\InsightsInteraction;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class InteractionConsoleChatRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'content' => [
                'required',
                'string',
            ],
            'interactionId' => [
                'sometimes',
                'string',
                Rule::exists(InsightsInteraction::class, 'id')
                    ->where('user_id', $this->authenticatedUser()->id),
            ],
            'systemRole' => [
                'nullable',
                'string',
                'max:65000',
            ],
            'taskPrompt' => [
                'nullable',
                'string',
                'max:65000',
            ],
            'applicationType' => [
                'nullable',
                Rule::enum(ApplicationType::class),
            ],
            'temperature' => [
                'nullable',
                'numeric',
            ],
            'numberOfRetrievalResults' => [
                'nullable',
                'numeric',
            ],
        ];
    }
}
