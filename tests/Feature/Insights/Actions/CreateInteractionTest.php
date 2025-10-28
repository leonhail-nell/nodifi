<?php

declare(strict_types=1);

use App\Insights\Actions\CreateInteraction;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CreateInteraction::class, function () {
    it('creates an interaction', function () {
        expect(app(CreateInteraction::class)->__invoke(
            createdBy: User::factory()->create(),
            insight: Insight::KnowledgeBase,
            systemRole: 'You are a helpful assistant.',
            taskPrompt: 'Help the user with their tasks.',
            applicationTypes: [ApplicationType::ConsumerAsset],
        ))
            ->toBeInstanceOf(InsightsInteraction::class)
            ->user->toBeInstanceOf(User::class)
            ->llm_model->toBe(LlmModel::default())
            ->knowledge_base->toBe(KnowledgeBase::default())
            ->system_role->toBe('You are a helpful assistant.')
            ->task_prompt->toBe('Help the user with their tasks.');
    });

    it('sets system role and task prompt to null when not passed in', function () {
        expect(app(CreateInteraction::class)->__invoke(
            createdBy: User::factory()->create(),
            insight: Insight::KnowledgeBase,
            applicationTypes: [ApplicationType::ConsumerAsset],
        ))
            ->toBeInstanceOf(InsightsInteraction::class)
            ->user->toBeInstanceOf(User::class)
            ->llm_model->toBe(LlmModel::default())
            ->knowledge_base->toBe(KnowledgeBase::default())
            ->system_role->toBe(null)
            ->task_prompt->toBe(null);
    });
});
