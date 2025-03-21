<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\LiabilityDetailsData;
use App\Enums\YesNo;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

class SaveIncomeRentalDetails extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        return match (true) {
            $traveller->income->kind_id !== (string) Kinds\Income::rentalIncome()->value => $traveller,
            $traveller->income->isPrevious() => $this->savePreviousAddress($traveller),
            $traveller->data->individualIncomeRentalAssetDetails->ownedOutright ?: false => $this->saveOwnedOutright($traveller),
            default => $this->saveWithLiability($traveller)
        };
    }

    private function savePreviousAddress(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        $this->deleteAssetLiabilitiesExpenses($traveller)
            ->saveAddress($traveller);

        return $traveller->refresh();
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
            ->syncLiabilities($traveller)
            ->saveLiabilities($traveller)
            ->savePeople($traveller)
            ->saveAddress($traveller);

        return $traveller->refresh();
    }

    private function saveAsset(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income);

        $financialObject->add(tap($financialObject->asset ?: $financialObject->income->application->assets()->create())->update([
            'kind_id' => (string) Kinds\Asset::investmentProperty(),
            'asset_value' => $traveller->data->individualIncomeRentalAssetDetails->assetValue?->toFloat(),
        ]));

        return $this;
    }

    private function saveLiabilities(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income->refresh());

        collect($traveller->data->individualIncomeRentalAssetDetails->liabilityDetails)->each(function (LiabilityDetailsData $liabilityDetails) use ($financialObject) {
            $liability = $financialObject->liabilities->firstWhere('id', $liabilityDetails->id)
                ?: $financialObject->income->application->liabilities()->create();

            $expense = $liability->expenses->first()
                ?: $financialObject->income->application->expenses()->create();

            $liability->update([
                'kind_id' => (string) $liabilityDetails->kind
                    ?: (string) Kinds\Liability::mortgageInvestment(),
                'amount_owing' => $liabilityDetails->amountOwing?->toFloat(),
                'amount_financed' => $liabilityDetails->amountFinanced?->toFloat(),
                'financial_institution' => $liabilityDetails->financialInstitution?->value,
                'other_institution' => $liabilityDetails->otherInstitution,
                'to_be_paid_out' => YesNo::fromBooleanValue($liabilityDetails->toBePaidOut)?->value,
            ]);

            $expense->update([
                'kind_id' => match ($liability->kind_id) {
                    (string) Kinds\Liability::lineOfCreditSecured() => (string) Kinds\Expense::lineOfCreditSecured(),
                    default => (string) Kinds\Expense::mortgageInvestment(),
                },
                'payment_amount' => $liabilityDetails->paymentAmount?->toFloat(),
                'payment_frequency' => $liabilityDetails->paymentFrequency?->value,
            ]);

            $financialObject->add($liability, $expense);
        });

        return $this;
    }

    private function syncLiabilities(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income->refresh());

        collect($financialObject->liabilities)
            ->reject(fn ($details) => collect($traveller->data->individualIncomeRentalAssetDetails->liabilityDetails)
                ->contains('id', $details->id))
            ->each(fn (Liability $liability) => $liability->expenses()->delete())
            ->each(fn (Liability $liability) => $liability->delete());

        return $this;
    }

    private function saveAddress(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income->refresh());

        $financialObject->attachAddress(tap($financialObject->address() ?: $traveller->income->application->addresses()->create())->update([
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

        $financialObject->asset->people()->detach();
        $financialObject->liabilities->map(fn ($liability) => $liability->people()->detach());
        $financialObject->expenses->map(fn ($expense) => $expense->people()->detach());
        $financialObject->attachParties($people);

        return $this;
    }

    private function setOwnedOutright(IncomeFormTraveller $traveller): self
    {
        FinancialObject::from($traveller->income->refresh())
            ->assetOwnership()->setOwnedOutright();

        return $this;
    }

    private function deleteAssetLiabilitiesExpenses(IncomeFormTraveller $traveller): self
    {
        $financialObject = FinancialObject::from($traveller->income->refresh());

        $financialObject->asset?->delete();
        $financialObject->liabilities->each->delete();
        $financialObject->expenses->each->delete();

        return $this;
    }
}
