<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application\UserSetting;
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
        public readonly bool $assetBroker,
        public readonly bool $internal,
    ) {
    }

    public static function fromUserSetting(UserSetting $userSetting): UserSettingData
    {
        return new self(
            boolval($userSetting->bid),
            boolval($userSetting->b2b),
            boolval($userSetting->assister),
            $userSetting->locked_rate,
            $userSetting->locked_discount,
            boolval($userSetting->can_submit_app_own),
            boolval($userSetting->can_submit_app_others),
            boolval($userSetting->can_select_app_owner_own),
            boolval($userSetting->can_select_app_owner_others),
            boolval($userSetting->attach_to_users_on_applications_created),
            boolval($userSetting->attach_to_users_on_applications_updated),
            boolval($userSetting->can_select_application),
            boolval($userSetting->can_select_quote),
            boolval($userSetting->can_select_tnf),
            boolval($userSetting->can_select_scenario),
            boolval($userSetting->can_select_app_consumer_asset),
            boolval($userSetting->can_select_app_consumer_personal),
            boolval($userSetting->can_select_app_commercial_asset),
            boolval($userSetting->can_select_app_commercial_funding),
            boolval($userSetting->can_select_app_inspector),
            boolval($userSetting->can_select_integrations),
            boolval($userSetting->can_select_credit_papers),
            boolval($userSetting->asset_broker),
            boolval($userSetting->owner->isInternal()),
        );
    }
}
