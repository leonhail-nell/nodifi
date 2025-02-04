<?php

declare(strict_types=1);

namespace App\Actions\Salesforce;

use App\Http\Requests\Api\CreateSalesforceApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

final class CreateCommercialTrustIndividualTrusteeApplication extends CreateApplication
{
    public function __invoke(CreateSalesforceApplicationRequest $request): Application
    {
        $this->createApplication($request);

        $this->createLoan(
            forBusinessPurposes: true,
            kind: Kinds\Loan::trust(),
            type: Values\LoanType::assetFinance()
        );

        [$applicants, $businesses] = $this->getParties($request->collect('businesses'));

        $people = $request->collect('people');

        AddApplicationPart::make($this->application)
            ->add($trust = $this->createBusiness($applicants->first() ?: []))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($this->application)
            ->add($this->createPerson($people->shift() ?: []))
            ->to($trust)
            ->as(Part::trustee())
            ->withPriority(1)
            ->save();

        $businesses->each(fn (array $business) => $this->createBusiness($business));
        $people->each(fn (array $person) => $this->createPerson($person));

        return $this->application;
    }
}
