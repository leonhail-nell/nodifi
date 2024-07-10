<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\State;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IncomeFormData extends Data
{
    public function __construct(
        public ?string $id,
        public Kinds\Income $kind,
        public IncomeSituation $situation,
        public IndividualIncomeData $individualIncome,
        public IndividualIncomeDetailsData $individualIncomeDetails,
        public IndividualIncomeBaseSalaryData $individualIncomeBaseSalary,
        public IndividualIncomeAdditionalPackageData $individualIncomeAdditionalPackage,
        public IndividualIncomeEmployerDetailsData $individualIncomeEmployerDetails,
        public IndividualIncomeBusinessDetailsData $individualIncomeBusinessDetails,
        public IncomeSplitData $incomeSplit,
        public AddressData $propertyAddress,
        public IndividualIncomeRentalAssetDetailsData $individualIncomeRentalAssetDetails,
    ) {
    }

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            id: null,
            kind: Kinds\Income::from($request->input('kind')),
            situation: IncomeSituation::from($request->input('situation')),
            individualIncome: IndividualIncomeData::fromRequest($request),
            individualIncomeDetails: IndividualIncomeDetailsData::fromRequest($request),
            individualIncomeBaseSalary: IndividualIncomeBaseSalaryData::fromRequest($request),
            individualIncomeAdditionalPackage: IndividualIncomeAdditionalPackageData::fromRequest($request),
            individualIncomeEmployerDetails: IndividualIncomeEmployerDetailsData::fromRequest($request),
            individualIncomeBusinessDetails: IndividualIncomeBusinessDetailsData::fromRequest($request),
            incomeSplit: IncomeSplitData::fromRequest($request),
            propertyAddress: new AddressData(
                streetNumber: $request->input('propertyAddress.streetNumber') ?: '',
                streetName: $request->input('propertyAddress.streetName') ?: '',
                streetType: $request->input('propertyAddress.streetType') ?: '',
                suburb: $request->input('propertyAddress.suburb') ?: '',
                state: State::whenFilled($request->input('propertyAddress.state')),
                postcode: $request->input('propertyAddress.postcode') ?: '',
            ),
            individualIncomeRentalAssetDetails: IndividualIncomeRentalAssetDetailsData::fromRequest($request),
        );
    }

    public static function fromIncome(Income $income): self
    {
        return new static(
            id: $income->id,
            kind: Kinds\Income::from($income->kind_id),
            situation: IncomeSituation::tryFrom($income->income_situation),
            individualIncome: IndividualIncomeData::fromIncome($income),
            individualIncomeDetails: IndividualIncomeDetailsData::fromIncome($income),
            individualIncomeBaseSalary: IndividualIncomeBaseSalaryData::fromIncome($income),
            individualIncomeAdditionalPackage: IndividualIncomeAdditionalPackageData::fromIncome($income),
            individualIncomeEmployerDetails: IndividualIncomeEmployerDetailsData::fromIncome($income),
            individualIncomeBusinessDetails: IndividualIncomeBusinessDetailsData::fromIncome($income),
            incomeSplit: IncomeSplitData::fromIncome($income),
            propertyAddress: new AddressData(
                streetNumber: $income->address?->street_number ?: '',
                streetName: $income->address?->street_name ?: '',
                streetType: $income->address?->street_type ?: '',
                suburb: $income->address?->suburb ?: '',
                state: State::whenFilled($income->address?->state),
                postcode: $income->address?->postcode ?: '',
                fullAddress: $income->address?->fullAddress() ?: '',
            ),
            individualIncomeRentalAssetDetails: IndividualIncomeRentalAssetDetailsData::fromIncome($income),
        );
    }
}
