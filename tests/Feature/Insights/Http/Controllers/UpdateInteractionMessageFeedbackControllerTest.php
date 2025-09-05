<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Enums\FeedbackRating;
use App\Insights\Http\Controllers\UpdateInteractionMessageFeedbackController;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
use App\Models\Application\InsightsInteractionMessageFeedback;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\putJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(UpdateInteractionMessageFeedbackController::class, function () {
    it('authenticates the endpoint', function () {
        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        putJson(route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => $interactionMessage->id]))
            ->assertUnauthorized();
    });

    it('updates existing feedback rating', function () {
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

        putJson(
            uri: route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::NotHelpful->value,
                'comment' => 'Updated comment',
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('interactionMessageId')
                ->where('rating', FeedbackRating::NotHelpful)
                ->where('comment', 'Updated comment')
                ->has('createdAt')
                ->has('updatedAt')
            );

        $this->assertDatabaseHas('insights_interaction_message_feedback', [
            'id' => $feedback->id,
            'insights_interaction_message_id' => $interactionMessage->id,
            'user_id' => $this->resolveActor('user')->id,
            'rating' => FeedbackRating::NotHelpful->value,
            'comment' => 'Updated comment',
        ]);
    });

    it('updates feedback rating only', function () {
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

        putJson(
            uri: route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::NotHelpful->value,
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('interactionMessageId')
                ->where('rating', FeedbackRating::NotHelpful)
                ->where('comment', null)
                ->has('createdAt')
                ->has('updatedAt')
            );

        $this->assertDatabaseHas('insights_interaction_message_feedback', [
            'id' => $feedback->id,
            'rating' => FeedbackRating::NotHelpful->value,
            'comment' => null,
        ]);
    });

    it('updates feedback comment', function () {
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
            'comment' => null,
        ]);

        putJson(
            uri: route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::Helpful->value,
                'comment' => 'Added a helpful comment',
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('interactionMessageId')
                ->where('rating', FeedbackRating::Helpful)
                ->where('comment', 'Added a helpful comment')
                ->has('createdAt')
                ->has('updatedAt')
            );

        $this->assertDatabaseHas('insights_interaction_message_feedback', [
            'id' => $feedback->id,
            'comment' => 'Added a helpful comment',
        ]);
    });

    it('validates required rating field', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        InsightsInteractionMessageFeedback::factory()->create([
            'user_id' => $this->resolveActor('user')->id,
            'insights_interaction_message_id' => $interactionMessage->id,
            'rating' => FeedbackRating::Helpful,
        ]);

        putJson(
            uri: route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => $interactionMessage->id]),
            data: []
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['rating']);
    });

    it('validates rating field values', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        InsightsInteractionMessageFeedback::factory()->create([
            'user_id' => $this->resolveActor('user')->id,
            'insights_interaction_message_id' => $interactionMessage->id,
            'rating' => FeedbackRating::Helpful,
        ]);

        putJson(
            uri: route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => 'invalid-rating',
            ]
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['rating']);
    });

    it('validates comment field type', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        InsightsInteractionMessageFeedback::factory()->create([
            'user_id' => $this->resolveActor('user')->id,
            'insights_interaction_message_id' => $interactionMessage->id,
            'rating' => FeedbackRating::Helpful,
        ]);

        putJson(
            uri: route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::Helpful->value,
                'comment' => 123,
            ]
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['comment']);
    });

    it('returns 404 when interaction message does not exist', function () {
        Passport::actingAs($this->resolveActor('user'));

        putJson(
            uri: route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => 'non-existent-id']),
            data: [
                'rating' => FeedbackRating::Helpful->value,
            ]
        )
            ->assertNotFound();
    });

    it('returns 404 when feedback does not exist for the interaction message', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        putJson(
            uri: route('api.v2.insights.interactions.messages.feedback.update', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::Helpful->value,
            ]
        )
            ->assertNotFound();
    });
});
