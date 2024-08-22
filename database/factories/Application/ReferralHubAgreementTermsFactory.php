<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreementTerms;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReferralHubAgreementTerms>
 */
class ReferralHubAgreementTermsFactory extends Factory
{
    private const DATE_FORMAT = 'Y-m-d';

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => sprintf(
                'Referral Hub Agreement Terms - %s - Version %s',
                $this->faker->dateTimeThisYear()->format(self::DATE_FORMAT),
                $this->faker->numberBetween(1, 9)
            ),
            'content' => $this->faker->paragraphs(10, true),
            'available' => $this->faker->boolean(80),
            'deleted_at' => null,
            'referral_hub_id' => null,
        ];
    }

    public function available(): self
    {
        return $this->state(fn () => [
            'available' => true,
        ]);
    }

    public function forHub(ReferralHub $hub): self
    {
        return $this->state(fn () => [
            'referral_hub_id' => $hub->id,
        ]);
    }
}
