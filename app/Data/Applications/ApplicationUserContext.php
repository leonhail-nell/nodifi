<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Enums\Applications\ApplicationFormType;
use App\Features\ApplicationInsights;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicationUserContext extends Data
{
    public function __construct(
        public bool $isCoPilotReferredBy,
        public bool $isEditApplicationDisabled,
        public bool $isBankStatementsAvailable,
        public bool $isBankStatementsDisabled,
        public bool $isDocumentCollectionAvailable,
        public bool $isDocumentCollectionDisabled,
        public bool $areApplicationInsightsAvailable,
        public bool $commercialSoleTraderSupported,
        public bool $canUpdateApplicationOwner = false,
        public bool $isChangeApplicationTypeDisabled = false,
    ) {}

    public static function fromApplicationAndUser(Application $application, User $user): self
    {
        $isCoPilotReferredBy = $application->isCoPilotReferredBy($user);

        return new self(
            isCoPilotReferredBy: $isCoPilotReferredBy,
            isEditApplicationDisabled: $application->isLocked() && $isCoPilotReferredBy,
            isBankStatementsAvailable: (! $application->isCoPilot())
                && $application->application_form_type !== ApplicationFormType::Commercial,
            isBankStatementsDisabled: blank($application->group?->mycrm_id) || $application->isClosed(),
            isDocumentCollectionAvailable: (! $application->isCoPilot())
                && $application->application_form_type !== ApplicationFormType::Commercial,
            isDocumentCollectionDisabled: $application->isClosed(),
            areApplicationInsightsAvailable: $user->features()->active(ApplicationInsights::class),
            commercialSoleTraderSupported: $user->features()->active(CommercialSoleTrader::class)
                && $application->application_form_type === ApplicationFormType::Commercial,
            canUpdateApplicationOwner: (is_null($application->group?->crm) || $application->group->can_access_new_crm)
                && User::query()
                    ->active()
                    ->accessible($user)
                    ->whereKeyNot($user->id)
                    ->exists(),
            isChangeApplicationTypeDisabled: $application->isClosed()
        );
    }
}
