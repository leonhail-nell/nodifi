<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;

final class CreateCommercialLendingApplication extends BaseCreateApplication
{
    public function __invoke(string $groupId, string $ownerId): Application
    {
        $application = $this->createEmptyApplication(
            groupId: $groupId,
            ownerUserId: $ownerId,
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
