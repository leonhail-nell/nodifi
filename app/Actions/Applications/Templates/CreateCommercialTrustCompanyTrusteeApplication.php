<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class CreateCommercialTrustCompanyTrusteeApplication extends BaseCreateApplication
{
    public function __invoke(CreateApplicationTemplateRequest $request): Application
    {
        $application = $this->createEmptyApplication($request->input('group_id'), $request->input('owner_user_id'));

        $this->attachLoan($application, Kinds\Loan::trust(), true, LoanType::assetFinance());

        $trust = $this->attachBusiness($application, Kinds\Business::trust());

        $company = $this->attachBusiness($application, Kinds\Business::company());

        AddApplicationPart::make($application)
            ->add($trust)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($application)
            ->add($company)
            ->to($trust)
            ->as(Kinds\Part::trustee())
            ->withPriority(1)
            ->save();

        return $this->completeApplicationCreation($application);
    }
}
