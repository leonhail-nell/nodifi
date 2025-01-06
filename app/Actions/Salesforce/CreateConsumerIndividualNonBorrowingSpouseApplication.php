<?php

declare(strict_types=1);

namespace App\Actions\Salesforce;

use App\Http\Requests\Api\CreateSalesforceApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

final class CreateConsumerIndividualNonBorrowingSpouseApplication extends CreateApplication
{
    public function __invoke(CreateSalesforceApplicationRequest $request): Application
    {
        $this->createApplication($request);

        $this->createLoan(false, LoanType::assetFinance());

        $applicant = $this->primaryApplicant($request->collect('people'));
        $spouse = $request->collect('people')->first(fn (array $person) => (bool) ($person['isApplicant'] ?? false) === false);

        AddApplicationPart::make($this->application)
            ->add($this->createPerson($applicant ?: []))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($this->createPerson($spouse ?? []))
            ->toLoan()
            ->as(Part::nonBorrowingSpouse())
            ->save();

        return $this->application;
    }
}
