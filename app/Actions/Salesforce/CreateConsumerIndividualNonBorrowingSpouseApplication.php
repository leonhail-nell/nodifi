<?php

declare(strict_types=1);

namespace App\Actions\Salesforce;

use App\Http\Requests\Api\CreateSalesforceApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

final class CreateConsumerIndividualNonBorrowingSpouseApplication extends CreateApplication
{
    public function __invoke(CreateSalesforceApplicationRequest $request): Application
    {
        $this->createApplication($request);

        $this->createLoan(
            forBusinessPurposes: false,
            kind: Kinds\Loan::individual(),
            type: Values\LoanType::assetFinance()
        );

        $applicant = $this->primaryApplicant($request->collect('people'));
        $spouse = $request->collect('people')->first(
            fn (array $person) => (bool) ($person['isApplicant'] ?? false) === false
        );

        AddApplicationPart::make($this->application)
            ->add($this->createPerson($applicant ?: []))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($this->createPerson($spouse ?? []))
            ->toLoan()
            ->as(Kinds\Part::nonBorrowingSpouse())
            ->save();

        return $this->application;
    }
}
