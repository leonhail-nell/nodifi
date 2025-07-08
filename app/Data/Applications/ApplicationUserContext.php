<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Enums\Applications\ApplicationFormType;
use App\Features\BankStatements;
use App\Features\DocumentCollection;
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
        public bool $isDocumentCollectionAvailable,
        public bool $canUpdateApplicationOwner = false,
    ) {}

    public static function fromApplicationAndUser(Application $application, User $user): self
    {
        $isCoPilotReferredBy = $application->isCoPilotReferredBy($user);

        return new self(
            isCoPilotReferredBy: $isCoPilotReferredBy,
            isEditApplicationDisabled: $application->isLocked() && $isCoPilotReferredBy,
            isBankStatementsAvailable: (! $application->isCoPilot())
                && $application->application_form_type !== ApplicationFormType::Commercial
                && filled($application->group?->mycrm_id)
                && $user->features()->active(BankStatements::class),
            isDocumentCollectionAvailable: (! $application->isCoPilot())
                && $application->application_form_type !== ApplicationFormType::Commercial
                && $user->features()->active(DocumentCollection::class),
            canUpdateApplicationOwner: is_null($application->group?->crm)
                && User::query()
                    ->active()
                    ->accessible($user)
                    ->whereKeyNot($user->id)
                    ->exists()
        );
    }
}
