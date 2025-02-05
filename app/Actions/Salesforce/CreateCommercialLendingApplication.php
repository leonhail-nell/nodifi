<?php

declare(strict_types=1);

namespace App\Actions\Salesforce;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Http\Requests\Api\CreateSalesforceApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

final class CreateCommercialLendingApplication extends CreateApplication
{
    public function __invoke(CreateSalesforceApplicationRequest $request): Application
    {
        $this->createApplication(
            request: $request,
            type: ApplicationType::commercialLending()
        );

        $this->createLoan(
            forBusinessPurposes: true,
            kind: Kinds\Loan::company(),
            type: Values\LoanType::unknown()
        );

        $part = AddApplicationPart::make($this->application)
            ->add($this->createBusiness($this->primaryApplicant($request)))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        BusinessAddedToRoleTree::dispatch($this->application, $part);

        return $this->application;
    }
}
