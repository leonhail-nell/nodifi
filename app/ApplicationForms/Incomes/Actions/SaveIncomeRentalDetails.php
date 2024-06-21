<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

class SaveIncomeRentalDetails extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        if ($this->doesntRequireRentalDetails($traveller->income)) {
            return $traveller;
        }

        return match ($traveller->data->individualIncomeRentalAssetDetails->ownedOutright) {
            true => $this->saveOwnedOutright($traveller),
            default => $this->saveWithLiability($traveller)
        };
    }

    private function doesntRequireRentalDetails(Income $income): bool
    {
        return $income->isPrevious() || $income->kind_id !== (string) Kinds\Income::rentalIncome()->value;
    }

    private function saveOwnedOutright(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        $this
            ->saveAsset($traveller)
            ->savePeople($traveller)
            ->saveAddress($traveller)
            ->setOwnedOutright($traveller);

        return $traveller->refresh();
    }

    private function saveWithLiability(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        $this
            ->saveAsset($traveller)
            ->saveLiability($traveller)
            ->savePeople($traveller)
            ->saveAddress($traveller);

        return $traveller->refresh();
    }

    private function saveAsset(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income);

        $financialObject->add(tap($financialObject->asset ?: Asset::create())->update([
            'kind_id' => (string) Kinds\Asset::investmentProperty(),
            'asset_value' => $traveller->data->individualIncomeRentalAssetDetails->assetValue?->toFloat(),
        ]));

        return $this;
    }

    private function saveLiability(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income->refresh());

        $liability = tap($financialObject->liabilities->first() ?: Liability::create())->update([
            'kind_id' => (string) $traveller->data->individualIncomeRentalAssetDetails->liabilityDetails->kind
                ?: (string) Kinds\Liability::mortgageInvestment(),
            'amount_owing' => $traveller->data->individualIncomeRentalAssetDetails->liabilityDetails->amountOwing?->toFloat(),
            'amount_financed' => $traveller->data->individualIncomeRentalAssetDetails->liabilityDetails->amountFinanced?->toFloat(),
            'financial_institution' => $traveller->data->individualIncomeRentalAssetDetails->liabilityDetails->financialInstitution?->value,
            'other_institution' => $traveller->data->individualIncomeRentalAssetDetails->liabilityDetails->otherInstitution,
            'to_be_paid_out' => YesNo::fromBooleanValue($traveller->data->individualIncomeRentalAssetDetails->liabilityDetails->toBePaidOut)?->value,
        ]);

        $expense = tap($financialObject->expenses->first() ?: Expense::create())->update([
            'kind_id' => match ($liability->kind_id) {
                (string) Kinds\Liability::lineOfCreditSecured() => (string) Kinds\Expense::lineOfCreditSecured(),
                default => (string) Kinds\Expense::mortgageInvestment(),
            },
            'payment_amount' => $traveller->data->individualIncomeRentalAssetDetails->liabilityDetails->paymentAmount?->toFloat(),
            'payment_frequency' => $traveller->data->individualIncomeRentalAssetDetails->liabilityDetails->paymentFrequency?->value,
        ]);

        $financialObject->add($liability, $expense);

        return $this;
    }

    private function saveAddress(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income->refresh());

        $financialObject->attachAddress(tap($financialObject->address() ?: Address::create())->update([
            'street_number' => $traveller->data->propertyAddress->streetNumber,
            'street_name' => $traveller->data->propertyAddress->streetName,
            'street_type' => $traveller->data->propertyAddress->streetType,
            'suburb' => $traveller->data->propertyAddress->suburb,
            'state' => $traveller->data->propertyAddress->state?->value,
            'postcode' => $traveller->data->propertyAddress->postcode,
        ]));

        return $this;
    }

    private function savePeople(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income->refresh());

        $people = Person::query()
            ->whereIn('id', $traveller->data->individualIncomeRentalAssetDetails->assignedTo)
            ->where('application_id', $traveller->income->application_id)
            ->get();

        $financialObject->attachParties($people);

        return $this;
    }

    private function setOwnedOutright(IncomeFormTraveller $traveller): self
    {
        FinancialObject::from($traveller->income->refresh())
            ->assetOwnership()->setOwnedOutright();

        return $this;
    }
}
