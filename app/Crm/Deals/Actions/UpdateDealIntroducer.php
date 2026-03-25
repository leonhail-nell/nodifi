<?php

declare(strict_types=1);

namespace App\Crm\Deals\Actions;

use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;

final readonly class UpdateDealIntroducer
{
    public function __invoke(
        Application $application,
        Source $source,
        ?Group $introducerGroup = null,
        ?User $introducerUser = null,
        ?User $introducerSupportUser = null,
    ): Application {
        $requiresIntroducer = match ($source) {
            Source::ReferralAssetFinanceExchange,
            Source::ReferralPrivateIntroducer => true,
            default => false,
        };

        $application->forceFill([
            'referred_by_id' => $requiresIntroducer ? $introducerUser?->id : null,
            'referred_by_support_id' => $requiresIntroducer ? $introducerSupportUser?->id : null,
        ])->save();

        $this->updateLead(
            application: $application,
            source: $source,
            introducerGroup: $introducerGroup,
            introducerUser: $introducerUser,
            requiresIntroducer: $requiresIntroducer
        );

        return $application->refresh();
    }

    private function updateLead(
        Application $application,
        Source $source,
        bool $requiresIntroducer,
        ?Group $introducerGroup,
        ?User $introducerUser,
    ): void {
        $leadData = [
            'source' => $source,
            'introducer_first_name' => null,
            'introducer_last_name' => null,
            'introducer_email' => null,
            'introducer_phone' => null,
            'introducer_business_name' => null,
            'introducer_business_abn' => null,
        ];

        if ($requiresIntroducer && filled($introducerGroup)) {
            $organisation = $introducerGroup->introducerOrganisationForBrokerGroup($application->groupOrFail());
            $individual = $introducerUser?->introducerIndividualForBrokerGroup($application->groupOrFail());

            $leadData['introducer_business_name'] = $organisation?->display_name
                ?: $individual?->display_name
                ?: $introducerGroup->name;
            $leadData['introducer_business_abn'] = $organisation?->abn
                ?: $individual?->abn
                ?: $introducerGroup->abn;

            if (filled($introducerUser)) {
                $leadData['introducer_first_name'] = $individual?->first_name ?: $introducerUser->first_name;
                $leadData['introducer_last_name'] = $individual?->last_name ?: $introducerUser->last_name;
                $leadData['introducer_email'] = $introducerUser->userSetting?->introducer_email ?: $introducerUser->email;
                $leadData['introducer_phone'] = $introducerUser->userSetting?->introducer_phone?->formatted() ?: $introducerUser->phone;
            }
        }

        $application
            ->leads()
            ->updateOrCreate([], $leadData);
    }
}
