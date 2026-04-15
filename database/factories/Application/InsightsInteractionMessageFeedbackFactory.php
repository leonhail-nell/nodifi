<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Insights\Enums\FeedbackRating;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InsightsInteractionMessageFeedbackFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'insights_interaction_message_id' => InsightsInteractionMessage::factory()
                ->for(InsightsInteraction::factory()),
            'rating' => $this->faker->randomElement(FeedbackRating::cases()),
            'comment' => $this->faker->optional()->sentence(),
        ];
    }

    public function helpful(): self
    {
        return $this->state([
            'rating' => FeedbackRating::Helpful,
        ]);
    }

    public function notHelpful(): self
    {
        return $this->state([
            'rating' => FeedbackRating::NotHelpful,
        ]);
    }

    public function withComment(?string $comment = null): self
    {
        return $this->state([
            'comment' => $comment ?: $this->faker->sentence(),
        ]);
    }

    public function withoutComment(): self
    {
        return $this->state([
            'comment' => null,
        ]);
    }
}
