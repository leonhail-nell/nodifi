<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;

class CreateCommercialLendingApplication extends BaseCreateApplication
{
    public function __invoke(CreateApplicationTemplateRequest $request): Application
    {
        $application = $this->createEmptyApplication(
            groupId: $request->group_id,
            ownerUserId: $request->owner_user_id,
            type: ApplicationType::commercialLending()
        );

        $this->attachLoan(
            application: $application,
            kind: Kinds\Loan::company(),
            forBusinessPurposes: true,
            loanType: LoanType::unknown()
        );

        return $this->completeApplicationCreation($application);
    }
}
