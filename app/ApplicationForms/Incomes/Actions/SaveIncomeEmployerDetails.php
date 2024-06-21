<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

class SaveIncomeEmployerDetails extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        if ($this->doesntRequireEmployerDetails($traveller->income)) {
            return $traveller;
        }

        $traveller->income->update([
            'employer_name' => $traveller->data->individualIncomeEmployerDetails->employerName,
            'abn' => $traveller->data->individualIncomeEmployerDetails->abn,
            'nature_of_business' => $traveller->data->individualIncomeEmployerDetails->natureOfBusiness,
            'employment_contact_person' => $traveller->data->individualIncomeEmployerDetails->contactPerson->name,
            'employment_contact_phone' => $traveller->data->individualIncomeEmployerDetails->contactPerson->landline,
            'contact_person_direct_mobile' => $traveller->data->individualIncomeEmployerDetails->contactPerson->directMobile,
        ]);

        $financialObject = FinancialObject::from($traveller->income);

        $financialObject->attachAddress(tap($financialObject->address() ?: Address::create())->update([
            'street_number' => $traveller->data->individualIncomeEmployerDetails->address->streetNumber,
            'street_name' => $traveller->data->individualIncomeEmployerDetails->address->streetName,
            'street_type' => $traveller->data->individualIncomeEmployerDetails->address->streetType,
            'suburb' => $traveller->data->individualIncomeEmployerDetails->address->suburb,
            'state' => $traveller->data->individualIncomeEmployerDetails->address->state?->value,
            'postcode' => $traveller->data->individualIncomeEmployerDetails->address->postcode,
        ]));

        return $traveller->refresh();
    }

    private function doesntRequireEmployerDetails(Income $income): bool
    {
        return ! $income->isPAYGEmployment();
    }
}
