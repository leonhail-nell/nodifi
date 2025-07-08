<?php

namespace Database\Factories\Application;

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\PrivacyDisclosure>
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
            'application_id' => Application::factory(),
            'person_id' => Person::factory(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'phone' => Str::of($this->faker->phoneNumber())->toAustralianPhoneNumber()->toString(),
            'email' => $this->faker->safeEmail(),
            'url' => null,
            'sent_at' => null,
            'signed_at' => null,
        ];
    }

    public function current()
    {
        return $this->state([
            'status' => PrivacyDisclosureStatus::Current,
            'created_at' => Date::now(),
        ]);
    }

    public function expired()
    {
        return $this->state([
            'status' => PrivacyDisclosureStatus::Expired,
            'created_at' => Date::today(),
        ]);
    }

    public function expiring()
    {
        return $this->state([
            'status' => PrivacyDisclosureStatus::Current,
            'expires_at' => Date::today(),
        ]);
    }

    public function generated()
    {
        return $this->state([
            'document_id' => $this->faker->uuid(),
            'url' => $this->faker->url(),
        ]);
    }

    public function sent()
    {
        return $this->state([
            'sent_at' => Date::now(),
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

    public function voided()
    {
        return $this->state([
            'status' => PrivacyDisclosureStatus::Void,
        ]);
    }
}
