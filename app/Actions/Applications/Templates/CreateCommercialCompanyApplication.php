<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class CreateCommercialCompanyApplication extends BaseCreateApplication
{
    public function __invoke(CreateApplicationTemplateRequest $request): Application
    {
        $application = $this->createEmptyApplication($request->group_id, $request->owner_user_id);

        $this->attachLoan($application, Kinds\Loan::company(), true, LoanType::assetFinance());

        AddApplicationPart::make($application)
            ->add($this->attachBusiness($application, Kinds\Business::company()))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return $this->completeApplicationCreation($application);
    }
}
