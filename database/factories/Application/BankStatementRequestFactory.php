<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\BankStatementRequest>
 */
class BankStatementRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [];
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
}
