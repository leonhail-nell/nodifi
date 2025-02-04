<?php

declare(strict_types=1);

namespace App\Actions\Salesforce;

use App\Http\Requests\Api\CreateSalesforceApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

final class CreateCommercialPaygChattelMortgageApplication extends CreateApplication
{
    public function __invoke(CreateSalesforceApplicationRequest $request): Application
    {
        $this->createApplication($request);

        $this->createLoan(
            forBusinessPurposes: true,
            kind: Kinds\Loan::individual(),
            type: Values\LoanType::assetFinance()
        );

        [$applicants, $people] = $this->getParties($request->collect('people'));

        AddApplicationPart::make($this->application)
            ->add($this->createPerson($applicants->first() ?: []))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $people->each(fn (array $person) => $this->createPerson($person));

        return $this->application;
    }
}
