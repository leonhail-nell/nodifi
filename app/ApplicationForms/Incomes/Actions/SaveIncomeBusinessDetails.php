<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

class SaveIncomeBusinessDetails extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        if ($this->doesntRequireBusinessDetails($traveller->income)) {
            return $traveller;
        }

        $traveller->income->update([
            'business_name' => $traveller->data->individualIncomeBusinessDetails->businessName,
            'nature_of_business' => $traveller->data->individualIncomeBusinessDetails->natureOfBusiness,
            'abn' => $traveller->data->individualIncomeBusinessDetails->abn,
            'self_employed_gst_registered' => YesNo::fromBooleanValue($traveller->data->individualIncomeBusinessDetails->gstRegistered)?->value,
            'self_employed_date_registered_gst' => $traveller->data->individualIncomeBusinessDetails->gstDateRegistered,
        ]);

        $financialObject = FinancialObject::from($traveller->income);

        $financialObject->attachAddress(tap($financialObject->address() ?: Address::create())->update([
            'street_number' => $traveller->data->individualIncomeBusinessDetails->address->streetNumber,
            'street_name' => $traveller->data->individualIncomeBusinessDetails->address->streetName,
            'street_type' => $traveller->data->individualIncomeBusinessDetails->address->streetType,
            'suburb' => $traveller->data->individualIncomeBusinessDetails->address->suburb,
            'state' => $traveller->data->individualIncomeBusinessDetails->address->state?->value,
            'postcode' => $traveller->data->individualIncomeBusinessDetails->address->postcode,
        ]));

        return $traveller->refresh();
    }

    private function doesntRequireBusinessDetails(Income $income): bool
    {
        return ! $income->isSelfEmployed();
    }
}
