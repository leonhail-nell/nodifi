<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Enums\FeedbackRating;
use App\Insights\Http\Controllers\CreateInteractionMessageFeedbackController;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
use App\Models\Application\InsightsInteractionMessageFeedback;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(CreateInteractionMessageFeedbackController::class, function () {
    it('authenticates the endpoint', function () {
        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        postJson(route('api.v2.insights.interactions.messages.feedback.store', [
            'interactionMessage' => $interactionMessage->id,
        ]))
            ->assertUnauthorized();
    });

    it('creates feedback with helpful rating', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        postJson(
            uri: route('api.v2.insights.interactions.messages.feedback.store', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::Helpful->value,
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('interactionMessageId')
                ->where('rating', FeedbackRating::Helpful)
                ->where('comment', null)
                ->has('createdAt')
                ->has('updatedAt')
            );

        $this->assertDatabaseHas('insights_interaction_message_feedback', [
            'insights_interaction_message_id' => $interactionMessage->id,
            'user_id' => $this->resolveActor('user')->id,
            'rating' => FeedbackRating::Helpful->value,
            'comment' => null,
        ]);
    });

    it('creates feedback with not helpful rating', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        postJson(
            uri: route('api.v2.insights.interactions.messages.feedback.store', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::NotHelpful->value,
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('interactionMessageId')
                ->where('rating', FeedbackRating::NotHelpful)
                ->where('comment', null)
                ->has('createdAt')
                ->has('updatedAt')
            );

        $this->assertDatabaseHas('insights_interaction_message_feedback', [
            'insights_interaction_message_id' => $interactionMessage->id,
            'user_id' => $this->resolveActor('user')->id,
            'rating' => FeedbackRating::NotHelpful->value,
            'comment' => null,
        ]);
    });

    it('creates feedback with rating and comment', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')
            ->create();

        postJson(
            uri: route('api.v2.insights.interactions.messages.feedback.store', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::Helpful->value,
                'comment' => 'This response was very helpful and accurate.',
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('interactionMessageId')
                ->where('rating', FeedbackRating::Helpful)
                ->where('comment', 'This response was very helpful and accurate.')
                ->has('createdAt')
                ->has('updatedAt')
            );

        $this->assertDatabaseHas('insights_interaction_message_feedback', [
            'insights_interaction_message_id' => $interactionMessage->id,
            'user_id' => $this->resolveActor('user')->id,
            'rating' => FeedbackRating::Helpful->value,
            'comment' => 'This response was very helpful and accurate.',
        ]);
    });

    it('validates required rating field', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();
        $interactionMessage = InsightsInteractionMessage::factory()
            ->forAssistant()
            ->for($interaction, 'interaction')->create();

        postJson(
            uri: route('api.v2.insights.interactions.messages.feedback.store', ['interactionMessage' => $interactionMessage->id]),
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

        postJson(
            uri: route('api.v2.insights.interactions.messages.feedback.store', ['interactionMessage' => $interactionMessage->id]),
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

        postJson(
            uri: route('api.v2.insights.interactions.messages.feedback.store', ['interactionMessage' => $interactionMessage->id]),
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

        postJson(
            uri: route('api.v2.insights.interactions.messages.feedback.store', ['interactionMessage' => 'non-existent-id']),
            data: [
                'rating' => FeedbackRating::Helpful->value,
            ]
        )
            ->assertNotFound();
    });

    it('prevents duplicate feedback creation', function () {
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

        postJson(
            uri: route('api.v2.insights.interactions.messages.feedback.store', ['interactionMessage' => $interactionMessage->id]),
            data: [
                'rating' => FeedbackRating::NotHelpful->value,
            ]
        )
            ->assertStatus(500);
    });
});
