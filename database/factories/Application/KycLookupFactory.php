<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\Enum\Kyc\Source;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\KycLookup>
 */
class KycLookupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'external_reference' => $this->faker->numerify('####-####-####-####'),
            'source' => Source::SimpleKyc,
            'entity' => 'Loan Market Group Asset Finance',
        ];
    }

    public function pending()
    {
        return $this->state(fn () => [
            'status' => LookupStatus::Pending,
        ]);
    }

    public function inProgress()
    {
        return $this->state(fn () => [
            'status' => LookupStatus::InProgress,
        ]);
    }

    public function complete()
    {
        return $this->state(fn () => [
            'status' => LookupStatus::Complete,
        ]);
    }

    public function expired()
    {
        return $this->state(fn () => [
            'status' => LookupStatus::Expired,
            'created_at' => Date::now()->subMinutes(5),
        ]);
    }
}
