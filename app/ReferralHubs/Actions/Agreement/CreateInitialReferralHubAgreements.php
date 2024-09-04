<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use RuntimeException;

class CreateInitialReferralHubAgreements
{
    public function __invoke(Group $group): void
    {
        $executor = $group->referralAgreementExecutors()->first();

        if (is_null($executor)) {
            return;
        }

        $this->createDefaultAgreements(
            ReferralHub::automaticallyCreateDefaultAgreement()->get(),
            $group,
            $executor
        );

        $this->createDefaultAgreements(
            ReferralHub::onlyEnterpriseAccessible()
                ->forEnterpriseId($group)
                ->get(),
            $group,
            $executor
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\ReferralHub>  $referralHubs
     */
    private function createDefaultAgreements(Collection $referralHubs, Group $group, User $executor): void
    {
        $referralHubs->each(function (ReferralHub $hub) use ($executor, $group) {
            // Only a single agreement can exist between a default referral hub and a group at any one time.
            throw_if(
                ReferralHubAgreement::forHubAndGroup($hub, $group)->exists(),
                RuntimeException::class,
                'A referral hub agreement already exists between these two parties'
            );

            if ($this->isRequestingGroupNotInTheHubEnterprise($hub, $group)
                || $this->isHubOnlyForEnterprise($hub, $group)) {
                return;
            }

            $terms = $hub->terms()->mostRecent()->first() ?: ReferralHubAgreementTerms::default()->first();

            $hub->agreements()->create([
                'group_id' => $group->id,
                'referral_hub_agreement_terms_id' => $terms->id,
                'rendered_terms' => $terms->rendered(
                    broker: $hub->group,
                    referrer: $group
                ),
                'created_by_id' => $executor->id,
                'executed_by_id' => $executor->id,
                'executed_at' => Date::now(),
            ]);
        });
    }

    private function isHubOnlyForEnterprise(ReferralHub $hub, Group $group): bool
    {
        return is_null($group->enterprise_id) && $hub->only_enterprise_accessible;
    }

    private function isRequestingGroupNotInTheHubEnterprise(ReferralHub $hub, Group $group): bool
    {
        return filled($group->enterprise_id) && ! in_array($group->enterprise_id, $hub->enterprise_ids ?: []);
    }
}
