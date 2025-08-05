<?php

declare(strict_types=1);

use App\Insights\Actions\CreateInteraction;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionPrompt;
use App\User;
use Database\Seeders\Tenant\App\InsightsInteractionPromptsSeeder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->seed(InsightsInteractionPromptsSeeder::class);
});

describe(CreateInteraction::class, function () {
    it('selects the default prompt for the insight', function () {
        expect(app(CreateInteraction::class)->__invoke(
            createdBy: User::factory()->create(),
            insight: Insight::KnowledgeBase
        ))
            ->toBeInstanceOf(InsightsInteraction::class)
            ->user->toBeInstanceOf(User::class)
            ->prompt->name->toBe('Nodi the Knowledgeable')
            ->llm_model->toBe(LlmModel::default())
            ->knowledge_base->toBe(KnowledgeBase::default());
    });

    it('will throw if attempting to create for a prompt not matching the insight provided', function () {
        $prompt = InsightsInteractionPrompt::factory()
            ->insight(Insight::KnowledgeBase)
            ->version(2)
            ->create();

        expect(fn () => app(CreateInteraction::class)->__invoke(
            createdBy: User::factory()->create(),
            insight: Insight::Quote,
            promptId: $prompt->id,
        ))->toThrow(ModelNotFoundException::class);
    });
});
