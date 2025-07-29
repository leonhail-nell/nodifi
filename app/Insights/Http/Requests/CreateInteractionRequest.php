<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests;

use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreateInteractionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'llmModel' => [
                Rule::enum(LlmModel::class),
            ],
            'knowledgeBase' => [
                Rule::enum(KnowledgeBase::class),
            ],
        ];
    }
}
