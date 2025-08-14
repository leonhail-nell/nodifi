<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests;

use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use Illuminate\Database\Query\Builder;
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
            'promptId' => [
                'nullable',
                'string',
                Rule::exists('insights_interaction_prompts', 'id')->where(fn (Builder $query) => $query
                    ->where('insight', $this->input('insight'))
                ),
            ],
            'llmModel' => [
                Rule::enum(LlmModel::class),
            ],
            'knowledgeBase' => [
                Rule::enum(KnowledgeBase::class),
            ],
        ];
    }
}
