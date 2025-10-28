<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests;

use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreateInteractionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'insight' => [
                'required',
                Rule::enum(Insight::class),
            ],
            'llmModel' => [
                Rule::enum(LlmModel::class),
            ],
            'knowledgeBase' => [
                Rule::enum(KnowledgeBase::class),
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
                'sometimes',
                Rule::enum(ApplicationType::class),
            ],
        ];
    }
}
