<?php

declare(strict_types=1);

namespace App\Data;

use App\Features\ApplicationInsights;
use App\Features\ClientPortal;
use App\Features\CommercialSoleTrader;
use App\Features\DirectIntegrations;
use App\Features\NewSubmitViaApi;
use App\Features\NodifiInsights;
use App\Features\NodifiInsightsConsole;
use App\Features\PrimaryScenarios;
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
        public bool $canCreateReferral,
        public bool $primaryScenarios,
        public bool $nodifiInsights,
        public bool $clientPortal,
        public bool $directIntegrations,
        public bool $applicationInsights,
        public bool $commercialSoleTrader,
        public bool $nodifiInsightsConsole,
    ) {}

    public static function fromUser(User $user): self
    {
        return new static(
            applications: (bool) ($user->userSetting?->can_select_application),
            tickAndFlicks: (bool) ($user->userSetting?->can_select_tnf),
            quotes: (bool) ($user->userSetting?->can_select_quote),
            scenarios: (bool) $user->userSetting?->can_select_scenario,
            applicationForms: (bool) $user->userSetting?->can_use_application_forms,
            equifax: filled($user->defaultGroup?->mycrm_id) || ($user->defaultGroup?->isEquifaxEnabled() ?: false),
            integrations: (bool) $user->userSetting?->can_select_integrations,
            internalUserFeatures: (bool) $user->isInternal(),
            newSubmitViaApi: $user->features()->active(NewSubmitViaApi::class),
            canCreateReferral: $user->canCreateDirectReferral(),
            primaryScenarios: $user->features()->active(PrimaryScenarios::class),
            nodifiInsights: $user->features()->active(NodifiInsights::class),
            clientPortal: $user->features()->active(ClientPortal::class),
            directIntegrations: $user->features()->active(DirectIntegrations::class),
            applicationInsights: $user->features()->active(ApplicationInsights::class),
            commercialSoleTrader: $user->features()->active(CommercialSoleTrader::class),
            nodifiInsightsConsole: $user->features()->active(NodifiInsightsConsole::class),
        );
    }
}
