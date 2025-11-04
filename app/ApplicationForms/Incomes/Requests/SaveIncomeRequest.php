<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Requests;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Enums\Applications\NoIncomeReason;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\State;
use App\Rules\Abn;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class SaveIncomeRequest extends FormRequest
{
    public function asTraveller(Income $income, Person $person): IncomeFormTraveller
    {
        return new IncomeFormTraveller(
            income: $income,
            data: IncomeFormData::fromRequest($this),
            person: $person,
        );
    }

    public function rules()
    {
        return [
            'kind' => [
                'required',
                new AcceptedEnum(Kinds\Income::class),
            ],
            'situation' => [
                'required',
                new AcceptedEnum(IncomeSituation::class),
            ],
            'individualIncome.startDate' => [
                'present',
                'nullable',
                'date',
            ],
            'individualIncome.endDate' => [
                'present',
                'nullable',
                'date',
            ],
            'individualIncome.onProbation' => [
                'nullable',
                'boolean',
            ],
            'individualIncome.employmentStatus' => [
                'present',
                'nullable',
                new AcceptedEnum(EmploymentJobStatus::class),
            ],
            'individualIncome.jobTitle' => [
                'present',
                'nullable',
                'string',
                'max:120',
            ],
            'individualIncomeDetails.incomeAmount' => [
                'present',
                'nullable',
                'numeric',
            ],
            'individualIncomeDetails.incomePeriod' => [
                'present',
                'nullable',
                Rule::in([
                    Frequency::weekly(),
                    Frequency::fortnightly(),
                    Frequency::monthly(),
                    Frequency::annual(),
                ]),
            ],
            'individualIncomeDetails.noIncomeReason' => [
                'present',
                'nullable',
                new Enum(NoIncomeReason::class),
            ],
            'individualIncomeDetails.additionalComments' => [
                'present',
                'nullable',
                'string',
            ],
            'individualIncomeDetails.otherBenefitDescription' => [
                'present',
                'nullable',
                'string',
            ],
            'individualIncomeBaseSalary.netStandardPay' => [
                'present',
                'nullable',
                'numeric',
            ],
            'individualIncomeBaseSalary.incomePeriod' => [
                'present',
                'nullable',
                Rule::in([
                    Frequency::weekly(),
                    Frequency::fortnightly(),
                    Frequency::monthly(),
                    Frequency::annual(),
                ]),
            ],
            'individualIncomeBaseSalary.grossAnnualIncome' => [
                'present',
                'nullable',
                'numeric',
            ],
            'individualIncomeBaseSalary.netMonthlyAmount' => [
                'present',
                'nullable',
                'numeric',
            ],
            'individualIncomeAdditionalPackage.overtimePay' => [
                'present',
                'nullable',
                'numeric',
            ],
            'individualIncomeAdditionalPackage.bonus' => [
                'present',
                'nullable',
                'numeric',
            ],
            'individualIncomeAdditionalPackage.commission' => [
                'present',
                'nullable',
                'numeric',
            ],
            'individualIncomeAdditionalPackage.workAllowance' => [
                'present',
                'nullable',
                'numeric',
            ],
            'individualIncomeEmployerDetails.employerName' => [
                'present',
                'nullable',
                'string',
                'max:128',
            ],
            'individualIncomeEmployerDetails.abn' => [
                'present',
                'nullable',
                'string',
                new Abn(),
            ],
            'individualIncomeEmployerDetails.natureOfBusiness' => [
                'present',
                'nullable',
                'string',
                'max:128',
            ],
            'individualIncomeEmployerDetails.address.streetNumber' => [
                'present',
                'nullable',
                'string',
                'max:40',
            ],
            'individualIncomeEmployerDetails.address.streetName' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'individualIncomeEmployerDetails.address.streetType' => [
                'present',
                'nullable',
                'string',
                'max:50',
            ],
            'individualIncomeEmployerDetails.address.suburb' => [
                'present',
                'nullable',
                'string',
                'max:80',
            ],
            'individualIncomeEmployerDetails.address.state' => [
                'present',
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'individualIncomeEmployerDetails.address.postcode' => [
                'present',
                'nullable',
                'string',
                'max:20',
            ],
            'individualIncomeBusinessDetails.businessName' => [
                'present',
                'nullable',
                'string',
                'max:128',
            ],
            'individualIncomeBusinessDetails.natureOfBusiness' => [
                'present',
                'nullable',
                'string',
                'max:128',
            ],
            'individualIncomeBusinessDetails.abn' => [
                'present',
                'nullable',
                new Abn(),
            ],
            'individualIncomeBusinessDetails.gstRegistered' => [
                'present',
                'nullable',
                'boolean',
            ],
            'individualIncomeBusinessDetails.gstDateRegistered' => [
                'present',
                'nullable',
                'date',
            ],
            'individualIncomeBusinessDetails.address.streetNumber' => [
                'present',
                'nullable',
                'string',
                'max:40',
            ],
            'individualIncomeBusinessDetails.address.streetName' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'individualIncomeBusinessDetails.address.streetType' => [
                'present',
                'nullable',
                'string',
                'max:50',
            ],
            'individualIncomeBusinessDetails.address.suburb' => [
                'present',
                'nullable',
                'string',
                'max:80',
            ],
            'individualIncomeBusinessDetails.address.state' => [
                'present',
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'individualIncomeBusinessDetails.address.postcode' => [
                'present',
                'nullable',
                'string',
                'max:20',
            ],
            'incomeSplit.splitRentalIncome' => [
                'present',
                'boolean',
                'nullable',
            ],
            'incomeSplit.primaryPerson.percentage' => [
                'present',
                'numeric',
                'nullable',
            ],
            'propertyAddress.streetNumber' => [
                'present',
                'nullable',
                'string',
                'max:40',
            ],
            'propertyAddress.streetName' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'propertyAddress.streetType' => [
                'present',
                'nullable',
                'string',
                'max:50',
            ],
            'propertyAddress.suburb' => [
                'present',
                'nullable',
                'string',
                'max:80',
            ],
            'propertyAddress.state' => [
                'present',
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'propertyAddress.postcode' => [
                'present',
                'nullable',
                'string',
                'max:20',
            ],
            'individualIncomeRentalAssetDetails.assignedTo' => [
                'present',
                'array',
            ],
            'individualIncomeRentalAssetDetails.assignedTo.*' => [
                'present',
                'distinct',
                Rule::exists(Person::class, 'id'),
            ],
            'individualIncomeRentalAssetDetails.assetValue' => [
                'present',
                'nullable',
                'numeric',
                'min:0',
            ],
            'individualIncomeRentalAssetDetails.ownedOutright' => [
                'present',
                'nullable',
                'boolean',
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails' => [
                'present',
                'array',
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.id' => [
                'nullable',
                'present',
                Rule::exists(Liability::class, 'id'),
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.kind' => [
                'present',
                'nullable',
                Rule::in([
                    (string) Kinds\Liability::mortgageInvestment(),
                    (string) Kinds\Liability::lineOfCreditSecured(),
                ]),
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.amountOwing' => [
                'present',
                'nullable',
                'numeric',
                'min:0',
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.amountFinanced' => [
                'present',
                'nullable',
                'numeric',
                'min:0',
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.financialInstitution' => [
                'present',
                'nullable',
                new AcceptedEnum(FinancialInstitution::class),
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.otherInstitution' => [
                'present',
                'nullable',
                'string',
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.toBePaidOut' => [
                'present',
                'nullable',
                'boolean',
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.paymentAmount' => [
                'present',
                'nullable',
                'numeric',
                'min:0',
            ],
            'individualIncomeRentalAssetDetails.liabilityDetails.*.paymentFrequency' => [
                'present',
                'nullable',
                Rule::in([
                    Frequency::weekly(),
                    Frequency::fortnightly(),
                    Frequency::monthly(),
                    Frequency::annual(),
                ]),
            ],
        ];
    }
}
