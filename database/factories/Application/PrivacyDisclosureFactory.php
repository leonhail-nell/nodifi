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
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
            'url' => null,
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

    public function generated()
    {
        return $this->state([
            'document_id' => $this->faker->uuid(),
            'url' => $this->faker->url(),
        ]);
    }

    public function signed()
    {
        return $this->state([
            'signed_at' => Date::now(),
        ]);
    }

    public function unsigned()
    {
        return $this->state([
            'signed_at' => null,
        ]);
    }
}
