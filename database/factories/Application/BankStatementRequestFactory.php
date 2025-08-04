<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\BankStatementRequest>
 */
class BankStatementRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'expires_at' => $this->faker->dateTimeBetween('now', '+1 week'),
        ];
    }

    public function sentTo(Person $person): self
    {
        return $this->state(fn () => [
            'recipient_id' => $person->id,
        ]);
    }

    public function forApplication(Application $application): self
    {
        return $this->state(fn () => [
            'application_id' => $application->id,
        ]);
    }

    public function withApplication(): self
    {
        return $this->forApplication(Application::factory()->create());
    }

    public function withRecipient(): self
    {
        return $this->sentTo(Person::factory()->create());
    }

    public function expired(): self
    {
        return $this->state([
            'expires_at' => Date::now()->subWeeks(2),
        ]);
    }
}
