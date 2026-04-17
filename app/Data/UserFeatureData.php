<?php

declare(strict_types=1);

namespace App\Data;

use App\Features\CommercialInvestmentProduct;
use App\Features\FinancialAnalysisCommentary;
use App\Features\FinancialScorecardImport;
use App\Features\NodifiInsightsConsole;
use App\Nodifi\Enum\RoleName;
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
        public bool $canCreateReferral,
        public bool $nodifiInsightsConsole,
        public bool $financialAnalysisCommentary,
        public bool $financialScorecardImport,
        public bool $canAccessBusinessDashboard,
        public bool $commercialInvestmentProduct,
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
            canCreateReferral: $user->canCreateDirectReferral(),
            nodifiInsightsConsole: $user->features()->active(NodifiInsightsConsole::class),
            financialAnalysisCommentary: $user->features()->active(FinancialAnalysisCommentary::class),
            financialScorecardImport: $user->features()->active(FinancialScorecardImport::class),
            canAccessBusinessDashboard: $user->hasRole([RoleName::GroupAppManager]),
            commercialInvestmentProduct: $user->features()->active(CommercialInvestmentProduct::class),
        );
    }
}
