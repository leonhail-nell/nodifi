<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class CreateConsumerIndividualNonBorrowingSpouseApplication extends BaseCreateApplication
{
    public function __invoke(CreateApplicationTemplateRequest $request): Application
    {
        $application = $this->createEmptyApplication($request->input('group_id'), $request->input('owner_user_id'));

        $this->attachLoan($application, Kinds\Loan::individual(), false, LoanType::assetFinance());

        AddApplicationPart::make($application)
            ->add($this->attachPerson($application, Kinds\Person::individual()))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        AddApplicationPart::make($application)
            ->add($this->attachPerson($application, Kinds\Person::individual()))
            ->toLoan()
            ->as(Kinds\Part::nonBorrowingSpouse())
            ->save();

        return $this->completeApplicationCreation($application);
    }
}
