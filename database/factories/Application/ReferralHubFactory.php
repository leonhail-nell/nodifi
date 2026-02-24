<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\User;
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
            'group_id' => Group::factory()->withReferralAgreementExecutor(['mycrm_id' => '123456'])->withBrokerDetails()->create(),
            'name' => $this->faker->company(),
            'loan_types' => $this->faker->randomElements(
                ReferralHubLoanType::cases(),
                $this->faker->numberBetween(1, count(ReferralHubLoanType::cases()))
            ),
            'description' => $this->faker->paragraph(),
            'available' => $this->faker->boolean(80),
            'open_for_new_agreements' => true,
            'deleted_at' => null,
        ];
    }

    public function open(): self
    {
        return $this->state(fn () => [
            'available' => true,
        ]);
    }

    public function onlyEnterpriseAccessible(): self
    {
        return $this->state(fn () => [
            'only_enterprise_accessible' => true,
        ]);
    }

    public function supportsCoPilots(): self
    {
        return $this->state(fn () => [
            'supports_co_pilot' => true,
        ]);
    }

    public function closed(): self
    {
        return $this->state(fn () => [
            'available' => false,
        ]);
    }

    public function closedForNewAgreements(): self
    {
        return $this->state(fn () => [
            'open_for_new_agreements' => false,
        ]);
    }

    public function withLoanType(ReferralHubLoanType $loanType): self
    {
        return $this->state(fn () => [
            'loan_types' => [$loanType],
        ]);
    }

    public function withEnterpriseIds(string ...$enterpriseIds): self
    {
        return $this->state(fn () => [
            'enterprise_ids' => $enterpriseIds,
        ]);
    }

    public function withReferralAgreementExecutor(): self
    {
        return $this->afterCreating(fn (ReferralHub $referralHub) => $referralHub->group->users()->save(
            User::factory()->referralAgreementExecutor()->groupAppManager()->active()->create([
                'default_group_id' => $referralHub->group->id,
            ])
        ));
    }
}
