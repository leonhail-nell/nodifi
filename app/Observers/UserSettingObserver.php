<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\Platform;
use App\Jobs\CreateDefaultAgreementsForGroup;
use App\Models\Application\UserSetting;
use App\Nodifi\Enum\RoleName;

class UserSettingObserver
{
    public function created(UserSetting $userSetting): void
    {
        CreateDefaultAgreementsForGroup::dispatchIf(
            $this->shouldCreateDefaultAgreements($userSetting),
            $userSetting->owner?->defaultGroup
        );
    }

    public function updated(UserSetting $userSetting): void
    {
        CreateDefaultAgreementsForGroup::dispatchIf(
            $this->shouldCreateDefaultAgreements($userSetting),
            $userSetting->owner?->defaultGroup
        );
    }

    public function saving(UserSetting $userSetting): void
    {
        if (! config('features.provision_users_via_nodifi.enabled')) {
            return;
        }

        $userSetting->forceFill([
            'attach_to_users_on_applications_created' => $this->shouldAttachToUsersOnApplicationsCreated($userSetting),
            'attach_to_users_on_applications_updated' => $this->shouldAttachToUsersOnApplicationsUpdated($userSetting),
            'can_submit_app_own' => (bool) $userSetting->introducer,
            'can_submit_app_others' => (bool) $userSetting->introducer_support,
            'can_select_app_owner_own' => $this->canSelectAppOwnerOwn($userSetting),
            'can_select_app_owner_others' => $this->canSelectAppOwnerOthers($userSetting),
        ]);
    }

    protected function shouldAttachToUsersOnApplicationsCreated(UserSetting $userSetting): bool
    {
        return $this->isIntroducerSupport($userSetting);
    }

    protected function shouldAttachToUsersOnApplicationsUpdated(UserSetting $userSetting): bool
    {
        return $this->isIntroducerSupport($userSetting);
    }

    protected function canSelectAppOwnerOwn(UserSetting $userSetting): bool
    {
        return $this->isIntroducer($userSetting);
    }

    protected function canSelectAppOwnerOthers(UserSetting $userSetting): bool
    {
        return $this->isIntroducerSupport($userSetting);
    }

    private function isIntroducer(UserSetting $userSetting): bool
    {
        return $this->isType('introducer', $userSetting);
    }

    private function isIntroducerSupport(UserSetting $userSetting): bool
    {
        return $this->isType('introducer_support', $userSetting);
    }

    private function isType(string $type, UserSetting $userSetting): bool
    {
        return $userSetting->$type
            || $userSetting->owner?->hasRole(RoleName::GroupAppManager)
            || $userSetting->owner?->hasRole(RoleName::TenantAppManager);
    }

    private function shouldCreateDefaultAgreements(UserSetting $userSetting): bool
    {
        return $userSetting->isDirty('can_execute_referral_hub_agreement')
            && filled($userSetting->owner?->defaultGroup)
            && $userSetting->owner->defaultGroup->platform !== Platform::Afx
            && $userSetting->owner->canExecuteReferralHubAgreement();
    }
}
