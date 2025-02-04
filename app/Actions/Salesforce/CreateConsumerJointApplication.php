<?php

declare(strict_types=1);

namespace App\Actions\Salesforce;

use App\Http\Requests\Api\CreateSalesforceApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

final class CreateConsumerJointApplication extends CreateApplication
{
    public function __invoke(CreateSalesforceApplicationRequest $request): Application
    {
        $this->createApplication($request);

        $this->createLoan(
            forBusinessPurposes: false,
            kind: Kinds\Loan::individual(),
            type: Values\LoanType::assetFinance()
        );

        [$applicants] = $this->getParties($request->collect('people'));

        AddApplicationPart::make($this->application)
            ->add($this->createPerson($applicants[0]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($this->createPerson($applicants[1] ?? []))
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->withPriority(2)
            ->save();

        return $this->application;
    }
}
