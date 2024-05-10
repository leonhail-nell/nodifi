<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Enums\ReferralHubs\ReferralHubAvailability;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReferralHub>
 */
class ReferralHubFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_id' => Group::factory(),
            'name' => $this->faker->company(),
            'logo_path' => $this->faker->randomElement([null, $this->faker->imageUrl()]),
            'loan_types' => $this->faker->randomElements(
                ReferralHubLoanType::cases(),
                $this->faker->numberBetween(1, count(ReferralHubLoanType::cases()))
            ),
            'description' => $this->faker->paragraph(),
            'availability' => $this->faker->randomElement(ReferralHubAvailability::cases()),
            'deleted_at' => $this->faker->boolean(20) ? $this->faker->dateTimeThisYear() : null,
        ];
    }

    public function open(): self
    {
        return $this->state(fn () => [
            'availability' => ReferralHubAvailability::Open,
        ]);
    }

    public function closed(): self
    {
        return $this->state(fn () => [
            'availability' => ReferralHubAvailability::Closed,
        ]);
    }

    public function withLoanType(ReferralHubLoanType $loanType): self
    {
        return $this->state(fn () => [
            'loan_types' => [$loanType],
        ]);
    }
}
