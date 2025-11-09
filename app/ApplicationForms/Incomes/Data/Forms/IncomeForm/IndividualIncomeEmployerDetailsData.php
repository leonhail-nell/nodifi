<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\State;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIncomeEmployerDetailsData extends Data
{
    public function __construct(
        public string $employerName,
        public string $abn,
        public string $natureOfBusiness,
        public AddressData $address,
        public ContactPersonData $contactPerson,
    ) {}

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            employerName: $request->input('individualIncomeEmployerDetails.employerName') ?: '',
            abn: $request->input('individualIncomeEmployerDetails.abn') ?: '',
            natureOfBusiness: $request->input('individualIncomeEmployerDetails.natureOfBusiness') ?: '',
            address: new AddressData(
                streetNumber: $request->input('individualIncomeEmployerDetails.address.streetNumber') ?: '',
                streetName: $request->input('individualIncomeEmployerDetails.address.streetName') ?: '',
                streetType: $request->input('individualIncomeEmployerDetails.address.streetType') ?: '',
                suburb: $request->input('individualIncomeEmployerDetails.address.suburb') ?: '',
                state: State::whenFilled($request->input('individualIncomeEmployerDetails.address.state')),
                postcode: $request->input('individualIncomeEmployerDetails.address.postcode') ?: '',
            ),
            contactPerson: new ContactPersonData(
                name: $request->input('individualIncomeEmployerDetails.contactPerson.name') ?: '',
                landline: $request->input('individualIncomeEmployerDetails.contactPerson.landline') ?: '',
                directMobile: $request->input('individualIncomeEmployerDetails.contactPerson.directMobile') ?: '',
            )
        );
    }

    public static function fromIncome(Income $income): self
    {
        return new static(
            employerName: $income->employer_name ?: '',
            abn: $income->abn ?: '',
            natureOfBusiness: $income->nature_of_business ?: '',
            address: new AddressData(
                streetNumber: $income->address?->street_number_raw ?: '',
                streetName: $income->address?->street_name ?: '',
                streetType: $income->address?->street_type ?: '',
                suburb: $income->address?->suburb ?: '',
                state: State::whenFilled($income->address?->state),
                postcode: $income->address?->postcode ?: '',
                fullAddress: $income->address?->fullAddress() ?: '',
            ),
            contactPerson: new ContactPersonData(
                name: $income->employment_contact_person ?: '',
                landline: $income->employment_contact_phone ?: '',
                directMobile: $income->contact_person_direct_mobile ?: ''
            )
        );
    }
}
