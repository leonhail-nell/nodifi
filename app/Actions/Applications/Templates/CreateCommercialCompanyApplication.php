<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class CreateCommercialCompanyApplication extends BaseCreateApplication
{
    public function __invoke(string $groupId, string $ownerId, bool $triggerCreated = true): Application
    {
        $application = $this->createEmptyApplication($groupId, $ownerId);

        $this->attachLoan($application, Kinds\Loan::company(), true, LoanType::assetFinance());

        AddApplicationPart::make($application)
            ->add($this->attachBusiness($application, Kinds\Business::company()))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return $this->completeApplicationCreation($application, $triggerCreated);
    }
}
