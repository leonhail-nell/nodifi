<?php

declare(strict_types=1);

namespace App\Data;

use App\Features\CommercialScenarios2025;
use App\User;
use Feature;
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
        public bool $commercialScenarios2025,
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
            commercialScenarios2025: Feature::for($user)->active(CommercialScenarios2025::class),
        );
    }
}
