<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Enums\YesNo;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\State;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIncomeBusinessDetailsData extends Data
{
    public function __construct(
        public string $businessName,
        public string $natureOfBusiness,
        public string $abn,
        public ?bool $gstRegistered,
        public ?CarbonInterface $gstDateRegistered,
        public AddressData $address,
    ) {
    }

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            businessName: $request->input('individualIncomeBusinessDetails.businessName') ?: '',
            natureOfBusiness: $request->input('individualIncomeBusinessDetails.natureOfBusiness') ?: '',
            abn: $request->input('individualIncomeBusinessDetails.abn') ?: '',
            gstRegistered: $request->input('individualIncomeBusinessDetails.gstRegistered'),
            gstDateRegistered: $request->date('individualIncomeBusinessDetails.gstDateRegistered'),
            address: new AddressData(
                streetNumber: $request->input('individualIncomeBusinessDetails.address.streetNumber') ?: '',
                streetName: $request->input('individualIncomeBusinessDetails.address.streetName') ?: '',
                streetType: $request->input('individualIncomeBusinessDetails.address.streetType') ?: '',
                suburb: $request->input('individualIncomeBusinessDetails.address.suburb') ?: '',
                state: State::whenFilled($request->input('individualIncomeBusinessDetails.address.state')),
                postcode: $request->input('individualIncomeBusinessDetails.address.postcode') ?: '',
            ),
        );
    }

    public static function fromIncome(Income $income): self
    {
        return new static(
            businessName: $income->business_name ?: '',
            natureOfBusiness: $income->nature_of_business ?: '',
            abn: $income->abn ?: '',
            gstRegistered: YesNo::tryFromNull($income->self_employed_gst_registered)?->toBoolean(),
            gstDateRegistered: $income->self_employed_date_registered_gst,
            address: new AddressData(
                streetNumber: $income->address?->street_number ?: '',
                streetName: $income->address?->street_name ?: '',
                streetType: $income->address?->street_type ?: '',
                suburb: $income->address?->suburb ?: '',
                state: State::whenFilled($income->address?->state),
                postcode: $income->address?->postcode ?: '',
                fullAddress: $income->address?->fullAddress() ?: '',
            ),
        );
    }
}
