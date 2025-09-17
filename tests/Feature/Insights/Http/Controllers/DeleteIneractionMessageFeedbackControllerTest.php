<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Enums\FeedbackRating;
use App\Insights\Http\Controllers\DeleteInteractionMessageFeedbackController;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
use App\Models\Application\InsightsInteractionMessageFeedback;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(DeleteInteractionMessageFeedbackController::class, function () {
    it('authenticates the endpoint', function () {
        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        deleteJson(route('api.v2.insights.interactions.messages.feedback.destroy', [
            'interactionMessage' => $interactionMessage->id,
        ]))
            ->assertUnauthorized();
    });

    it('deletes existing feedback rating', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        $feedback = InsightsInteractionMessageFeedback::factory()->create([
            'user_id' => $this->resolveActor('user')->id,
            'insights_interaction_message_id' => $interactionMessage->id,
            'rating' => FeedbackRating::Helpful,
            'comment' => 'Original comment',
        ]);

        deleteJson(
            uri: route('api.v2.insights.interactions.messages.feedback.destroy', [
                'interactionMessage' => $interactionMessage->id,
            ])
        )
            ->assertNoContent();

        $this->assertDatabaseMissing('insights_interaction_message_feedback', [
            'id' => $feedback->id,
        ]);
    });

    it('deletes nothing if no feedback rating exists', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        deleteJson(
            uri: route('api.v2.insights.interactions.messages.feedback.destroy', [
                'interactionMessage' => $interactionMessage->id,
            ])
        )
            ->assertNoContent();
    });
});
