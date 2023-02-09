<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Address;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Income as IncomeEnum;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\Lookups\Pepper\ApplicantAssets;
use App\Nodifi\Enum\Values\Lookups\Pepper\AssetsCategory;
use App\Nodifi\Enum\Values\Lookups\Pepper\AssetsType;
use App\Nodifi\Enum\Values\Lookups\Pepper\BasicExpenses;
use App\Nodifi\Enum\Values\Lookups\Pepper\BikeType;
use App\Nodifi\Enum\Values\Lookups\Pepper\EmploymentsType;
use App\Nodifi\Enum\Values\Lookups\Pepper\Gender;
use App\Nodifi\Enum\Values\Lookups\Pepper\Income as PepperIncomeEnum;
use App\Nodifi\Enum\Values\Lookups\Pepper\Liabilities;
use App\Nodifi\Enum\Values\Lookups\Pepper\LiabilitiesExpenses;
use App\Nodifi\Enum\Values\Lookups\Pepper\MaritalStatus as PepperMaritalStatus;
use App\Nodifi\Enum\Values\Lookups\Pepper\OtherExpensesLiabilities;
use App\Nodifi\Enum\Values\Lookups\Pepper\OtherExpensesLiving;
use App\Nodifi\Enum\Values\Lookups\Pepper\ResidentialStatus;
use App\Nodifi\Enum\Values\Lookups\Pepper\State;
use App\Nodifi\Enum\Values\Lookups\Pepper\Status;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Lenders\Pepper\Enum\Format;
use App\Nodifi\Lenders\Pepper\Enum\Owner;
use Illuminate\Support\Collection;

trait Pepper
{
    use CommonHelper;

    public function getApplicationNo(Collection $lenderSubmissions): ?string
    {
        if (is_null($lenderSubmission = $lenderSubmissions->where('active', 1)->last())) {
            return null;
        }

        return data_get($lenderSubmission, 'external_reference');
    }

    public function getApplicants(Collection $people): array
    {
        $data = $people->filter->isBorrower()->map(function (Person $person) {
            $key = $person->isPrimaryApplicant() ? 'primaryIndividualApplicant' : 'additionalIndividualApplicant';

            return data_set($details, "{$key}", array_merge($this->getPersonalInfo($person), [
                'addresses' => $this->getAddresses($person),
                'employments' => $this->getEmployments($person),
                'applicantNCCP' => $this->getApplicantNCCP($person),
            ]));
        })->collapse()->toArray();

        if ($this->isNonBorrowingSpouse()) {
            data_fill($data, 'primaryIndividualApplicant.jointIncomeDeclaration', $this->getJointIncomeDeclaration($people->last()));
        }

        return $data;
    }

    private function getApplicantNCCP(Person $person): array
    {
        $nccpDetails = [
            'whatIsThePurposeOfThisApplication' => $person->lender_pepper_purpose,
            'whyDoesThisLoanTermSuitYourRequirements' => $person->lender_pepper_term_suit,
            'whyDoesThisLoanTermSuitYourRequirementsDetails' => $person->lender_pepper_term_suit_details,
            'whatAreYouLookingForInYourLoan' => $person->lender_pepper_loan_looking_for,
            'anyForeseeableChangesImpactingLoanRepayment' => boolval(data_get($person, 'lender_pepper_foreseeable_change')),
            'typeOfChangeExpected' => $person->lender_pepper_change_expected,
            'howApplicantIntendToDoLoanRepaymentAfterChange' => $person->lender_pepper_loan_repayment_after_change,
            'increaseInLoanAmountForFinancingCostOfInsurance' => boolval(data_get($person, 'lender_pepper_increase_loan_amount')),
            'balloonPaymentAtTheEndOfTheLoan' => boolval(data_get($person, 'lender_pepper_is_balloon_payment')),
            'whatToDoWithBalloonPaymentAtTheEndOfTheLoanTerm' => $person->lender_pepper_balloon_payment,
            'whyAreYouLookingAtRefinancing' => $person->lender_pepper_reduced_payment,
            'detailedReasonForReinancing' => $person->lender_pepper_detailed_reason_for_refinance,
            'isApplicantPlanningToRetireBeforeLoanCompletion' => boolval(data_get($person, 'lender_pepper_is_planning_to_retire')),
        ];

        if (! empty($propose = $this->getApplicantProposeToRepay($person))) {
            data_fill($nccpDetails, 'howTheApplicantProposeToRepayTheLoan', $propose);
        }

        return DataHelpers::removeEmptyItemsFromArray($nccpDetails);
    }

    private function getApplicantProposeToRepay(Person $person): array
    {
        return DataHelpers::removeEmptyItemsFromArray([
            'response' => $person->lender_pepper_response,
            'details' => $person->lender_pepper_details,
        ]);
    }

    private function getPersonalInfo(Person $person): array
    {
        $maritalStatus = optional(PepperMaritalStatus::fromNodifi($person->marital_status))->value;
        $licenseState = ucwords(strtolower(trim($person->drivers_licence_state)));
        $data = [
            'applicantId' => (string) $person->id,
            'title' => $this->getPersonTitle($person),
            'firstName' => $person->first_name,
            'middleName' => $person->middle_name,
            'lastName' => $person->last_name,
            'dateOfBirth' => optional($person->date_of_birth)->format('Y-m-d'),
            'mobile' => $person->mobile_phone,
            'homePhone' => $person->other_phone,
            'email' => $person->email,
            'gender' => optional(Gender::fromNodifi($person->gender))->value,
            'maritalStatus' => $maritalStatus,
            'numberOfDependants' => $person->number_of_dependants,
            'residencyStatus' => $person->lender_pepper_residency,
            'driversLicence' => [
                'number' => $person->drivers_licence_number,
                'state' => optional(State::fromNodifi($licenseState))->value,
                'expiry' => optional($person->drivers_licence_expiry)->format('Y-m-d'),
                'cardNumber' => $person->drivers_licence_card_number,
            ],
        ];

        if (! empty($person->passport_number)) {
            $data['passport'] = [
                'number' => $person->passport_number,
                'country' => $this->getCountryCode($person->primary_country_of_citizenship),
                'expiry' => optional($person->passport_expiry)->format('Y-m-d'),
            ];
        }

        if (! empty($otherName = $this->getOtherName($person))) {
            $data['otherName'] = $otherName;
        }

        if (! $person->isPrimaryApplicant() && in_array($maritalStatus, [
            MaritalStatus::married(),
            MaritalStatus::deFacto(),
        ])) {
            $data['relationshipWithprimaryIndividualApplicant'] = $person->lender_pepper_relationship;
        }

        return DataHelpers::removeEmptyItemsFromArray($data);
    }

    private function getOtherName(Person $person): array
    {
        return DataHelpers::removeEmptyItemsFromArray([
            'firstName' => $person->other_first_name,
            'middleName' => $person->other_middle_name,
            'lastName' => $person->other_last_name,
        ]);
    }

    private function isNonBorrowingSpouse(): bool
    {
        return optional($this->application->calculation->application_type)->isConsumerIndividualNonBorrowingSpouse() ?: false;
    }

    private function getJointIncomeDeclaration(Person $person): array
    {
        return DataHelpers::removeEmptyItemsFromArray([
            'partnerEmailAddress' => $person->email,
            'partnerFirstName' => $person->first_name,
            'partnerMiddleName' => $person->middle_name,
            'partnerLastName' => $person->last_name,
            'partnerMobileNumber' => $person->mobile_phone,
            'partnerIncome' => $this->getTotalMonthlyIncome($person->incomes()->get()),
            'partnerIncomeFrequency' => Frequency::monthly()->value,
        ]);
    }

    private function getAddresses(Person $person): array
    {
        $currentOccupancy = $person->occupancies->filter->isCurrent()->first();

        return [
            'currentAddress' => array_merge(
                ['mailingAsResidential' => boolval($currentOccupancy->lender_pepper_is_mailing_residential)],
                ($person->isPrimaryApplicant())
                    ? array_merge(
                        $this->getAddress($currentOccupancy->address),
                        $this->getDefaultAddressDetails($currentOccupancy)
                    )
                    : $this->getDefaultAddressDetails($currentOccupancy),
            ),
            'previousAddress' => $person->occupancies->filter->isPrevious()->map(fn (Occupancy $occupancy) => array_merge(
                $this->getAddress($occupancy->address),
                $this->getDefaultAddressDetails($occupancy)
            ))->values()->toArray(),
        ];
    }

    private function getAddress(Address $address): array
    {
        if (! empty($address)) {
            $details = [
                'addressId' => (string) $address->id,
                'format' => Format::nonStandard()->value,
                'state' => optional(State::fromNodifi($address->state))->value,
                'suburb' => $address->suburb,
                'postcode' => $address->postcode,
                'countryCode' => $this->getCountryCode($address->country),
                'addressLine1' => $this->formatAddressLine1($address),
            ];

            return $details;
        }
    }

    private function getDefaultAddressDetails(Occupancy $occupancy): array
    {
        return [
            'timeAtAddressInMonths' => $occupancy->start_date->diffInMonths($occupancy->end_date),
            'residentialStatus' => optional(ResidentialStatus::fromNodifi($occupancy->residential_situation))->value,
        ];
    }

    private function getEmployments(Person $person): array
    {
        return $person->incomes->whereNotNull('employment_job_status')->map(function (Income $income) {
            $employments = [
                'employmentId' => (string) $income->id,
                'type' => optional(EmploymentsType::fromNodifi($income->employment_job_status))->value,
                'status' => optional(Status::fromNodifi($income->income_situation))->value,
                'occupation' => $income->lender_pepper_occupation,
                'timeAtEmploymentInMonths' => $income->period_in_months ?? 0,
            ];

            data_fill($employments, 'employer', $this->getEmployer($income));

            return DataHelpers::removeEmptyItemsFromArray($employments);
        })->toArray();
    }

    private function getEmployer(Income $income): object
    {
        if (! is_null($income->employment_contact_phone) && ! str_starts_with($income->employment_contact_phone, '0')) {
            $income->employment_contact_phone = '0'.substr($income->employment_contact_phone, 1);
        }

        $phoneNumber = preg_replace('/[^0-9]+/', '', $income->employment_contact_phone);
        $phoneKey = str_starts_with($phoneNumber, '04') ? 'mobile' : 'phone';

        $employer = [
            'contactName' => $income->employment_contact_person,
            'name' => $income->entityName(),
            'industry' => $income->lender_pepper_industry,
            'ABN' => $income->abn,
            $phoneKey => $phoneNumber,
        ];

        if (! empty($address = $income->address)) {
            data_fill($employer, 'address', $this->getAddress($address));
        }

        return (object) DataHelpers::removeEmptyItemsFromArray($employer);
    }

    public function getIncome(Collection $incomes): array
    {
        return $incomes
            ->reject(fn (Income $income) => $income->kind_id === IncomeEnum::noIncome()->value)
            ->map(function (Income $income) {
                $kind = IncomeEnum::tryFrom($income->kind->name);
                $type = PepperIncomeEnum::fromNodifi($kind->label);

                $incomeDetails = [
                    'incomeId' => (string) $income->id,
                    'type' => optional($type)->label ?? null,
                    'amount' => $this->formatAmount($income->net_monthly_amount),
                    'frequency' => Frequency::monthly()->value,
                    'owner' => $this->getOwner($income->people),
                ];

                if (optional($type)->isOther() ?: false) {
                    $incomeDetails['description'] = vsprintf('%s %s', [
                        $income->additional_notes,
                        $income->income_additional_comments,
                    ]);
                }

                return DataHelpers::removeEmptyItemsFromArray($incomeDetails);
            })
        ->values()
        ->toArray();
    }

    public function getBasicExpenses(Expense $expense): array
    {
        return collect($expense->only([
            'lender_pepper_living_basic',
            'living_lifestyle',
            'lender_pepper_living_clothing',
            'lender_pepper_living_travel',
            'lender_pepper_living_utilities',
            'living_utilities_and_rates',
            'living_tv_and_communications',
            'living_child_care_fees',
            'living_education',
            'lender_pepper_living_home_insurance',
            'lender_pepper_living_vehicle_insurance',
        ]))
            ->map(fn ($value, $field) => DataHelpers::removeEmptyItemsFromArray([
                'type' => optional(BasicExpenses::fromNodifi($field))->value,
                'amount' => $this->formatAmount($value),
                'frequency' => Frequency::monthly()->value,
            ]))
            ->values()
            ->toArray();
    }

    public function getOtherExpenses(Expense $expense, Collection $expLiabilities): array
    {
        return collect($expense->only([
            'lender_pepper_living_household',
            'lender_pepper_living_additional_vehicle',
            'lender_pepper_living_owner_occupied',
            'lender_pepper_living_investment',
            'living_family_maintenance',
            'lender_pepper_living_life_insurance',
            'lender_pepper_living_medical',
            'living_other_living_expenses',
        ]))
            ->map(function ($value, $field) use ($expense) {
                $type = optional(OtherExpensesLiving::fromNodifi($field));
                $details = [
                    'type' => $type->value,
                    'amount' => $this->formatAmount($value),
                    'frequency' => Frequency::monthly()->value,
                ];

                if (optional($type->isOther()) ?: false) {
                    $details['description'] = $expense->lender_pepper_living_description ?: $expense->kind->name;
                }

                return DataHelpers::removeEmptyItemsFromArray($details);
            })
            ->values()
            ->merge($this->getNonLivingOtherExpenses($expLiabilities))
            ->toArray();
    }

    private function getNonLivingOtherExpenses(Collection $expLiabilities): array
    {
        return DataHelpers::removeEmptyItemsFromArray($expLiabilities->map(function ($expense) {
            if (is_null($type = OtherExpensesLiabilities::fromNodifi($expense->kind->name))) {
                return;
            }

            $details = [
                'type' => $type->value,
                'amount' => $this->formatAmount($expense->payment_amount),
                'frequency' => Frequency::monthly()->value,
            ];

            return $details;
        })->toArray());
    }

    public function getApplicantAssets(Collection $assets): array
    {
        return $assets->map(fn (Asset $asset) => DataHelpers::removeEmptyItemsFromArray([
            'applicantAssetId' => (string) $asset->id,
            'type' => optional(ApplicantAssets::fromNodifi($asset->kind->name))->value,
            'value' => $asset->asset_value,
        ]))->toArray();
    }

    public function getLiabilities(?Collection $liabilities): array
    {
        return $liabilities->map(fn (Liability $liability) => DataHelpers::removeEmptyItemsFromArray([
            'liabilityId' => (string) $liability->id,
            'type' => ($liability->expenses->isEmpty())
                ? (optional(Liabilities::fromNodifi($liability->kind->name))->value ?: '')
                : (optional(LiabilitiesExpenses::fromNodifi($liability->expenses->first()->kind->name ?? null))->value ?: ''),
            'outstandingAmount' => $liability->amount_owing,
            'financier' => $liability->financial_institution,
            'expenseAmount' => $liability->expenses->isEmpty()
            ? 0
            : $liability->expenses->bcsum(fn (Expense $expense) => $this->getMonthlyValue(
                $expense->payment_amount,
                $expense->payment_frequency
            )),
            'expenseFrequency' => Frequency::monthly()->value,
            'limit' => $liability->credit_limit,
            'description' => $liability->liability_description,
        ]))->toArray();
    }

    public function getFinancialDetails(Loan $loan): array
    {
        return DataHelpers::removeEmptyItemsFromArray([
            'loanTermInMonths' => (string) $loan->lender_submission_fields->termMonths,
            'paymentFrequency' => Frequency::monthly()->value,
            'interestRate' => floatval($loan->customer_discount_rate),
            'originationFee' => $loan->requested_broker_fee,
        ]);
    }

    public function getAssets(Collection $purchases): array
    {
        return $purchases->map(function (Purchase $purchase) {
            $type = AssetsType::fromNodifi($purchase->kind->name);

            $details = DataHelpers::removeEmptyItemsFromArray([
                'category' => optional(AssetsCategory::fromNodifi($type->value ?? null))->value,
                'type' => $type->value ?? null,
                'nvic' => $purchase->nvic,
                'class' => $purchase->condition,
                'assetCost' => $purchase->purchase_price,
                'deposit' => $purchase->cash_deposit,
                'yearOfManufacture' => $purchase->year_of_manufacture,
                'vin' => data_get($purchase, 'vin'),
                'registrationNumber' => data_get($purchase, 'registration_number'),
                'odometer' => (int) $purchase->odometer ?: 0,
                'complianceDate' => optional($purchase->compliance_date)->format('Y-m-d'),
                'colour' => data_get($purchase, 'colour'),
                'registrationState' => optional(State::fromNodifi($purchase->registration_state))->value,
                'engineNumber' => data_get($purchase, 'engine_number'),
                'balloonAmount' => $this->application->loan->requested_balloon ?: 0,
                'tradeIn' => [
                    'value' => $purchase->trade_in_amount ?: 0,
                    'payoutAmount' => $purchase->payout_amount ?: 0,
                ],
            ]);

            if (in_array($purchase->kind_id, [
                PurchaseKind::motorbikeRoadRegistered(),
                PurchaseKind::trailBikeUnregistered(),
            ])) {
                $details['bikeType'] = optional(BikeType::fromNodifi($purchase->kind->name))->value;
            }

            return $details;
        })->toArray();
    }

    private function getOwner(Collection $people): string
    {
        return $people->first()->isPrimaryApplicant() ? Owner::primary()->value : Owner::coBorrower()->value;
    }

    private function formatAmount($amount)
    {
        return (float) $amount ?? 0.00;
    }

    private function formatAddressLine1($address)
    {
        return sprintf('%s %s %s', $address->street_number, $address->street_name, $address->street_type);
    }
}
