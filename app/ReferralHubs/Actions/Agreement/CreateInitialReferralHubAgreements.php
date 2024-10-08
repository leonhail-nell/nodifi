<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class CreateInitialReferralHubAgreements
{
    public function __construct(
        private ExecuteReferralHubAgreement $executeReferralHubAgreement,
    ) {}

    public function __invoke(Group $group): void
    {
        $executor = $group->referralAgreementExecutors()->first();

        if (is_null($executor?->defaultGroup)) {
            Log::info('No default group found for executor', [
                'executor' => $executor,
            ]);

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
            if (ReferralHubAgreement::forHubAndGroup($hub, $group)->exists()
                || $this->isRequestingGroupNotInTheHubEnterprise($hub, $group)
                || $this->isHubOnlyForEnterprise($hub, $group)) {
                return;
            }

            $this->executeReferralHubAgreement->__invoke($executor, $hub);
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
