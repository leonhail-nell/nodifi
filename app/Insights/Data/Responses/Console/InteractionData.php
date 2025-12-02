<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses\Console;

use App\Data\Data;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InteractionData extends Data
{
    public function __construct(
        public string $id,
        public Insight $insight,
        public ?string $title,
        public bool $pinned,
        public LlmModel $llmModel,
        public KnowledgeBase $knowledgeBase,
        /** @var \App\Insights\Data\Responses\Console\InteractionMessageData[] */
        public array $messages,
        public ?string $taskPrompt,
        public ?string $systemRole,
        public ?ApplicationType $applicationType,
        public ?float $temperature,
        public ?int $numberOfRetrievalResults,
    ) {}

    public static function fromInteraction(InsightsInteraction $interaction): self
    {
        return new self(
            id: $interaction->id,
            insight: $interaction->insight,
            title: $interaction->title,
            pinned: (bool) ($interaction->pinned),
            llmModel: $interaction->llm_model,
            knowledgeBase: $interaction->knowledge_base,
            messages: $interaction
                ->messages()
                ->userAndAssistant()
                ->orderBy('created_at')
                ->get()
                ->map(InteractionMessageData::fromInteractionMessage(...))
                ->values()
                ->all(),
            taskPrompt: $interaction->task_prompt,
            systemRole: $interaction->system_role,
            applicationType: $interaction->application_types?->first(),
            temperature: $interaction->temperature,
            numberOfRetrievalResults: $interaction->number_of_retrieval_results,
        );
    }
}
