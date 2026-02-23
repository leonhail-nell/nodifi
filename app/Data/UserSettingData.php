<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\Platform;
use App\Models\Application\UserSetting;
use Illuminate\Support\Facades\Gate;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class UserSettingData extends Data
{
    public function __construct(
        public readonly bool $bid,
        public readonly bool $b2b,
        public readonly bool $assister,
        public readonly ?float $lockedRate,
        public readonly ?float $lockedDiscount,
        public readonly bool $canSubmitAppOwn,
        public readonly bool $canSubmitAppOthers,
        public readonly bool $canSelectAppOwnerOwn,
        public readonly bool $canSelectAppOwnerOthers,
        public readonly bool $attachToUsersOnApplicationsCreated,
        public readonly bool $attachToUsersOnApplicationsUpdated,
        public readonly bool $canSelectApplication,
        public readonly bool $canSelectQuote,
        public readonly bool $canSelectTnf,
        public readonly bool $canSelectScenario,
        public readonly bool $canSelectAppConsumerAsset,
        public readonly bool $canSelectAppConsumerPersonal,
        public readonly bool $canSelectAppCommercialAsset,
        public readonly bool $canSelectAppCommercialFunding,
        public readonly bool $canSelectAppInspector,
        public readonly bool $canSelectIntegrations,
        public readonly bool $canSelectCreditPapers,
        public readonly bool $canImpersonateUsers,
        public readonly bool $assetBroker,
        public readonly bool $internal,
        public readonly bool $canViewGroups,
        public readonly bool $canExecuteReferralHubAgreement,
    ) {}

    public static function fromUserSetting(UserSetting $userSetting): UserSettingData
    {
        return new self(
            (bool) ($userSetting->bid),
            (bool) ($userSetting->b2b),
            (bool) ($userSetting->assister),
            $userSetting->locked_rate,
            $userSetting->locked_discount,
            (bool) ($userSetting->can_submit_app_own),
            (bool) ($userSetting->can_submit_app_others),
            (bool) ($userSetting->can_select_app_owner_own),
            (bool) ($userSetting->can_select_app_owner_others),
            (bool) ($userSetting->attach_to_users_on_applications_created),
            (bool) ($userSetting->attach_to_users_on_applications_updated),
            (bool) ($userSetting->can_select_application),
            (bool) ($userSetting->can_select_quote),
            (bool) ($userSetting->can_select_tnf),
            (bool) ($userSetting->can_select_scenario),
            (bool) ($userSetting->can_select_app_consumer_asset),
            (bool) ($userSetting->can_select_app_consumer_personal),
            (bool) ($userSetting->can_select_app_commercial_asset),
            (bool) ($userSetting->can_select_app_commercial_funding),
            (bool) ($userSetting->can_select_app_inspector),
            (bool) ($userSetting->can_select_integrations),
            (bool) ($userSetting->can_select_credit_papers),
            (bool) ($userSetting->can_impersonate_users && Platform::tryFrom($userSetting->owner?->platform ?: '') === Platform::Nodifi),
            (bool) ($userSetting->asset_broker),
            (bool) ($userSetting->owner->isInternal()),
            (bool) (Gate::forUser($userSetting->owner)
                ->allows('update', $userSetting->owner->defaultGroup)),
            (bool) ($userSetting->can_execute_referral_hub_agreement),
        );
    }
}
