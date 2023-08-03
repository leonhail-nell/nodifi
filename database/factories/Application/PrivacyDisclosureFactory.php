<?php

namespace Database\Factories\Application;

use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PrivacyDisclosure>
 */
class PrivacyDisclosureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'person_id' => Person::factory(),
            'url' => $this->faker->url(),
            'sent_at' => null,
            'signed_at' => null,
        ];
    }

    public function current()
    {
        return $this->state([
            'created_at' => Date::now(),
        ]);
    }

    public function expired()
    {
        return $this->state([
            'created_at' => Date::now()->subDays(PrivacyDisclosure::EXPIRATION_DAYS)->subDay(),
        ]);
    }
}
