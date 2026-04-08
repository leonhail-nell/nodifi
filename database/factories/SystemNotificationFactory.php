<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\NotificationType;
use App\Models\SystemNotification;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SystemNotification> */
class SystemNotificationFactory extends Factory
{
    protected $model = SystemNotification::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->sentence(),
            'severity' => $this->faker->randomElement(NotificationType::cases()),
            'platforms' => [],
            'crms' => [],
            'start_date' => now()->subHour(),
            'end_date' => now()->addDay(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => [
            'start_date' => now()->subHour(),
            'end_date' => now()->addDay(),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'start_date' => now()->subDays(2),
            'end_date' => now()->subDay(),
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => [
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
        ]);
    }
}
