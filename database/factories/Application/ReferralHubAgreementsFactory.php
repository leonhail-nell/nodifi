<?php

namespace Database\Factories\Application;

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreementTerms;
use App\User;
use Date;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\ReferralHubAgreements>
 */
class ReferralHubAgreementsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $group = Group::factory()->create();
        $groupAppManager = User::factory()->groupAppManager()->create([
            'default_group_id' => $group->id,
        ]);

        return [
            'group_id' => $group->id,
            'referral_hub_id' => ReferralHub::factory()->open(),
            'referral_hub_agreement_terms_id' => ReferralHubAgreementTerms::factory()->available(),
            'created_by_id' => $groupAppManager,
            'executed_by_id' => $groupAppManager,
            'executed_at' => Date::now(),
        ];
    }

    public function terminated(User $user): self
    {
        return $this->state(fn () => [
            'terminatedBy' => $user,
            'terminated_at' => Date::now(),
        ]);
    }
}
