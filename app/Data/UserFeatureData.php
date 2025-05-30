<?php

declare(strict_types=1);

namespace App\Data;

use App\Features\BankStatements;
use App\Features\EquifaxForApplications;
use App\Features\NewSubmitViaApi;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class UserFeatureData
{
    public function __construct(
        public bool $applications,
        public bool $tickAndFlicks,
        public bool $quotes,
        public bool $scenarios,
        public bool $applicationForms,
        public bool $equifax,
        public bool $integrations,
        public bool $internalUserFeatures,
        public bool $newSubmitViaApi,
        public bool $bankStatements,
        public bool $equifaxForApplications,
        public bool $canCreateReferral,
    ) {}

    public static function fromUser(User $user): self
    {
        return new static(
            applications: (bool) ($user->userSetting?->can_select_application),
            tickAndFlicks: (bool) ($user->userSetting?->can_select_tnf),
            quotes: (bool) ($user->userSetting?->can_select_quote),
            scenarios: (bool) $user->userSetting?->can_select_scenario,
            applicationForms: (bool) $user->userSetting?->can_use_application_forms,
            equifax: (bool) $user->defaultGroup?->isEquifaxEnabled() === true,
            integrations: (bool) $user->userSetting?->can_select_integrations,
            internalUserFeatures: (bool) $user->isInternal(),
            newSubmitViaApi: $user->features()->active(NewSubmitViaApi::class),
            bankStatements: $user->features()->active(BankStatements::class),
            equifaxForApplications: $user->features()->active(EquifaxForApplications::class),
            canCreateReferral: $user->canCreateDirectReferral(),
        );
    }
}
