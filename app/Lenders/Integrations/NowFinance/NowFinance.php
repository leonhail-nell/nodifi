<?php

namespace App\Lenders\Integrations\NowFinance;

use App\Enums\LivingExpenseType;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Lenders\CommonHelper;
use App\Lenders\Integrations\NowFinance\Enum\StreetType;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait NowFinance
{
    use CommonHelper;

    public function getOriginationFeeCriteria($amount)
    {
        switch ($amount) {
            case $amount >= 5000 && $amount <= 7999:
                return 550;

                break;

            case $amount >= 8000 && $amount <= 9999:
                return 880;

                break;

            case $amount >= 10000 && $amount <= 19999:
                return 990;

                break;

            case $amount >= 20000 && $amount <= 50000:
                return 1650;

                break;

                // 50001+
            default:
                return 1990;

                break;
        }
    }

    public function getApplicantDetails(Collection $applicants, array $enums)
    {
        return $applicants->map(function ($applicant) use ($enums) {
            $prefix = (! $applicant->isPrimaryApplicant()) ? 'partner_' : '';

            $currOccupancy = $this->getCurrentOccupancy($occupancies = $applicant->occupancies);
            $currIncome = $this->getCurrentIncome($applicant->incomes()->get());
            $addresses = $this->getAddresses($occupancies, $enums, $prefix);

            $details = [
                $prefix.'first_name' => $applicant->first_name,
                $prefix.'middle_name' => $applicant->middle_name,
                $prefix.'last_name' => $applicant->last_name,
                $prefix.'dob' => $applicant->date_of_birth->format('Y-m-d'),
                $prefix.'gender' => data_get($enums, "gender.{$applicant->gender}"),
                $prefix.'mobile_phone' => $applicant->mobile_phone,
                $prefix.'email' => $applicant->email,

                $prefix.'residential_status' => data_get($enums, "residential_status.{$currOccupancy->residential_situation}"),
                $prefix.'marital_status' => data_get($enums, "marital_status.{$applicant->marital_status}"),
                $prefix.'dependents' => $applicant->number_of_dependants,
                $prefix.'employment_status' => data_get($enums, "employment_status.{$currIncome->employment_job_status}") ?? 'other',
                $prefix.'primary_id_type' => $this->getPrimaryIdType($applicant),
                $prefix.'passport_number' => $applicant->passport_number,
                $prefix.'passport_expiry_date' => (! empty($applicant->passport_expiry)) ? $applicant->passport_expiry->format('Y-m-d') : '',
                $prefix.'driver_licence_number' => $applicant->drivers_licence_number ?: '0000000000',
                $prefix.'licence_cardnumber' => $applicant->drivers_licence_card_number,
                $prefix.'driver_licence_expires_at' => (! empty($applicant->drivers_licence_expiry)) ? $applicant->drivers_licence_expiry->format('Y-m-d') : '',
                $prefix.'driver_licence_origin_state_code' => data_get($enums, "state.{$applicant->drivers_licence_state}"),
            ];

            return array_merge($details, $addresses);
        })->collapse()->toArray();
    }

    public function getNumberOfDebts(array $debts)
    {
        return count(Arr::where($debts, function ($value, $key) {
            return str_starts_with($key, 'debt_amount_');
        }));
    }

    public function getDebts(string $loanPurpose, Application $application)
    {
        if ($loanPurpose === 'Debt Consolidation') {
            return collect([
                ...$application->primaryApplicant()?->liabilities->filter->isToBePaidOut() ?? [],
                ...optional($application->secondaryPerson()?->liabilities)
                    ->filter(fn ($liability) => $liability->isToBePaidOut())
                    ?->reject(fn ($liability) => $liability->isShared()) ?? [],
            ])
                ->values()
                ->mapWithKeys(fn (Liability $liability, int $key) => [
                    'debt_payee_'.($key + 1) => $liability->kind?->name,
                    'debt_amount_'.($key + 1) => Money::make($liability->amount_owing)->toDecimal(),
                ])
                ->all();
        }

        return [];
    }

    public function getApplicantEmployerDetails($applicants, $enums)
    {
        $applicantEmployerDetails = [];

        foreach ($applicants as $applicant) {
            $prefix = $applicant->isPrimaryApplicant() ? '' : 'partner_';
            $incomes = $applicant->incomes->sortByDesc('start_date');

            $employerIncomeDetails = $this->getEmployerIncomeDetails($incomes, $enums, $prefix);

            $currentIncome = $incomes->first->isCurrent();
            $previousIncome = ($incomes->first->isPrevious()) ? $incomes->first->isPrevious() : $incomes->first->isSecondary();

            $details = [
                $prefix.'duration_months' => (int) $currentIncome?->months_active ?: 1,
                $prefix.'previous_duration_months' => (int) $previousIncome?->months_active,
            ];

            $applicantEmployerDetails = array_merge($applicantEmployerDetails, $details, $employerIncomeDetails);
        }

        return $applicantEmployerDetails;
    }

    public function getDurationMonths($incomes, $situation)
    {
        if ($situation == 'current') {
            return floor($this->getTimeInEmploymentMonths($incomes));
        } else {
            return floor(ProxyHelpers::getTimeInPreviousEmploymentMonths($incomes));
        }
    }

    public function getEmployerIncomeDetails($incomes, $enums, $prefix)
    {
        $details[$prefix.'other_income_after_tax'] = 0;
        $details[$prefix.'income_after_tax'] = 0;

        /** @var \App\Models\Application\Income $income */
        foreach ($incomes as $income) {
            $employmentStatus = data_get($enums, "employment_status.{$income->employment_job_status}") ?? 'other';
            $situation = ($income->isPrevious() || $income->isSecondary()) ? 'previous_' : '';
            $incomePeriod = Frequency::monthly()->value;

            if ($employmentStatus == 'other') {
                $details[$prefix.$situation.'other_employment_description'] = $income->kind?->name;
            }

            if (is_null($income->net_monthly_amount) && ($income->income_kind?->isProperty() ?: false)) {
                $incomeAfterTax = $this->getIncomeAfterTax($income->investment_income, $incomePeriod);
            } else {
                $incomeAfterTax = $this->getIncomeAfterTax($income->net_monthly_amount, $incomePeriod);
            }

            if (! $income->isPrevious()) {
                $details[$prefix.'income_after_tax'] += (int) round($incomeAfterTax, 2);
            }
            $details[$prefix.'income_frequency'] = data_get($enums, "income_frequency.{$incomePeriod}");
            $details[$prefix.'annual_bonus'] = 0;
            $details[$prefix.'sales_incentive_commission'] = 0;

            if (in_array($income->income_kind, [Income::PAYGEmployment(), Income::selfEmployed()]) || $income->isCentreLink()) {
                $details[$prefix.$situation.'job_description'] = $income->job_title ?: '';
                $details[$prefix.$situation.'employer_name'] = $income->employer_name ?: '';
                $details[$prefix.$situation.'employment_status'] = $employmentStatus;

                if ($employmentStatus == 'self_employed') {
                    $details[$prefix.$situation.'employer_australian_business_number'] = $income->abn;
                    $details[$prefix.$situation.'job_description'] = $income->nature_of_business ?: '';
                    $details[$prefix.$situation.'employer_name'] = $income->business_name ?: '';
                } else {
                    $details[$prefix.$situation.'employer_primary_contact_phone_number'] = $income->employer_contact_phone ?: '0800000000';
                }

                $details[$prefix.'annual_bonus'] = (int) ! empty($income->net_monthly_amount)
                    ? round(($income->bonus_monthly_net / $income->net_monthly_amount) * 100)
                    : 0;
                $details[$prefix.'sales_incentive_commission'] = (int) ! empty($income->net_monthly_amount)
                    ? round($income->commission_monthly_net / $income->net_monthly_amount) * 100
                    : 0;
            } else {
                if (IncomeSituation::tryFrom($income->income_situation)?->equals(IncomeSituation::secondary())) {
                    if (! empty($income->net_monthly_amount)) {
                        $otherIncomeAfterTax = $this->getIncomeAfterTax($income->net_monthly_amount, $incomePeriod);

                        $details[$prefix.'other_income_after_tax'] += (int) round($otherIncomeAfterTax, 2);
                        $details[$prefix.'other_income_frequency'] = data_get($enums, "income_frequency.{$incomePeriod}");
                        $details[$prefix.'other_income_description'] = 'Secondary Income';
                    }
                }
            }
        }

        return $details;
    }

    public function getIncomeAfterTax($netMonthlyAmount, $incomePeriod)
    {
        return round(NormalisePaymentFrequency::make(
            Frequency::tryFrom($incomePeriod),
            $netMonthlyAmount ?: 0
        )->toMonthly());
    }

    public function getLivingExpensesDetails($expenses, $enums)
    {
        $livingExpenses = $expenses->filter->isLivingExpenses()->mapWithKeys(function (Expense $expense) {
            return [
                'general_wellbeing' => $this->getGeneralWellbeingLivingExpenses($expense),
                'residence_cost' => $this->getResidenceCostLivingExpenses($expense),
                'transport_insurance' => $this->getTransportInsuranceLivingExpenses($expense),
                'other_living_expenses' => $this->getOtherLivingExpenses($expense),
            ];
        });

        $monthlyRentalExpenses = (int) ceil($expenses
            ->filter(fn ($expense) => in_array($expense->kind?->name, $enums['monthly_rental_repayments']))
            ->sum('payment_amount'));

        return $livingExpenses->merge(['monthly_rental_repayments' => $monthlyRentalExpenses])->toArray();
    }

    public function getAccommodationExpensesDetails($liabilities, $enums)
    {
        $details = [
            'mortgage_repayment_periodic_amount' => 0,
            'credit_card_limit' => 0,
            'credit_card_balance' => 0,
            'other_loan_repayment_periodic_amount' => 0,
            'other_loan_current_balance' => 0,
            'mortgage_current_balance' => 0,
        ];

        foreach ($liabilities as $liability) {
            if (in_array($liability->kind?->name, $enums['mortgage_repayment_periodic_amount'])) {
                $details['mortgage_repayment_periodic_amount'] = $liability->expenses
                    ->map(fn (Expense $expense) => $this->getMonthlyPayment(
                        $expense->payment_frequency,
                        $expense->payment_amount
                    ))
                    ->sum();
            }

            if (in_array($liability->kind?->name, $enums['credit_card_limit'])) {
                $details['credit_card_limit'] += $liability->credit_limit;
            }

            if (in_array($liability->kind?->name, $enums['credit_card_balance'])) {
                $details['credit_card_balance'] += $liability->amount_owing;
            }

            if (in_array($liability->kind?->name, $enums['other_loan_repayment_periodic_amount'])) {
                $expenses = $liability->expenses()->pluck('payment_amount')->toArray();
                $details['other_loan_repayment_periodic_amount'] += array_sum($expenses);
            }

            if (in_array($liability->kind?->name, $enums['other_loan_current_balance'])) {
                $details['other_loan_current_balance'] += $liability->amount_owing;
            }

            if (in_array($liability->kind?->name, $enums['mortgage_current_balance'])) {
                $details['mortgage_current_balance'] += $liability->amount_owing;
            }
        }

        return collect($details)->map(fn ($expense) => (int) round($expense))->toArray();
    }

    public function getPrimaryIdType($person)
    {
        if (! empty($person->drivers_licence_number)) {
            return 'driver_licence';
        } else {
            return 'passport';
        }
    }

    public function getAddresses($occupancies, $enums, $prefix)
    {
        $addresses[$prefix.'length_residence'] = $this->getLengthResidence($occupancies);

        return array_merge($addresses, $occupancies->take(2)
            ->mapWithKeys(function (Occupancy $occupancy) use ($prefix, $enums) {
                $situation = Str::lower($occupancy->occupancy_situation);
                $fullAddress = $occupancy->isCurrent()
                    ? [$prefix.'address' => $occupancy->address->fullAddress()]
                    : [$prefix.'previous_address' => $occupancy->address->fullAddress()];

                return array_merge($fullAddress, [
                    $prefix.$situation.'_unit_number' => $occupancy->address->unit_number,
                    $prefix.$situation.'_street_number' => $occupancy->address->street_number,
                    $prefix.$situation.'_street_name' => $occupancy->address->street_name,
                    $prefix.$situation.'_street_type' => StreetType::tryFrom(Str::upper($occupancy->address->street_type))?->value ?: StreetType::Street->value,
                    $prefix.$situation.'_postcode' => $occupancy->address->postcode,
                    $prefix.$situation.'_suburb' => $occupancy->address->suburb,
                    $prefix.$situation.'_state' => $state = $this->getState($occupancy, $enums['state']),
                    $prefix.$situation.'_country' => Str::of($state)->isNotEmpty() ? 'australia' : null,
                ]);
            })->all());
    }

    public function getLengthResidence($occupancies)
    {
        return $occupancies->first->isCurrent()->monthsActive ?: 1;
    }

    public function getMonthlyPayment($repaymentFrequency, $repaymentAmount)
    {
        $frequency = Str::lower($repaymentFrequency);

        if ($frequency == 'weekly') {
            return ($repaymentAmount * 52) / 12;
        } elseif ($frequency == 'fortnightly') {
            return ($repaymentAmount * 26) / 12;
        }

        return $repaymentAmount;
    }

    public function getAdditionalLoanPurpose($loan, $applicants, $numOfDebts)
    {
        $totalDebtAmount = $applicants->map(fn ($person) => collect($this->getDebts($loan->personal_loan_reason, $person->application))->sum(fn ($value) => is_numeric($value) ? $value : 0))->sum();

        if ($numOfDebts > 0
            && $totalDebtAmount < $loan->lender_submission_fields->requiredLoanAmount->toInteger()
        ) {
            return [
                'loan_amount' => $loan->lender->nowFinance->additionalLoanAmount->toFloat(),
                'loan_purpose' => $loan->lender->nowFinance->additionalLoanPurpose,
                'description' => $loan->lender->nowFinance->additionalDescription,
            ];
        }

        return [];
    }

    public function getExpensePercentage(?Person $nonBorrowingSpouse)
    {
        $nonBorrowingSpouseExp = $nonBorrowingSpouse?->expenses()
            ->whereNotNull('lender_now_finance_accommodations_payed_by_partner')
            ->orWhereNotNull('lender_now_finance_living_expenses_payed_by_partner')
            ->first();

        return [
            'lender_now_finance_accommodations_payed_by_partner' => $nonBorrowingSpouseExp?->lender_now_finance_accommodations_payed_by_partner ?: 0,
            'lender_now_finance_living_expenses_payed_by_partner' => $nonBorrowingSpouseExp?->lender_now_finance_living_expenses_payed_by_partner ?: 0,
        ];
    }

    private function getSharedLivingExpenseAmount(int $sharedCount, Money $sumLivingExpenses): int
    {
        return (int) ceil($sumLivingExpenses
            ->toRational()
            ->dividedBy($sharedCount === 0 ? 1 : $sharedCount)
            ->toMoney()
            ->toFloat());
    }

    private function getState(Occupancy $occupancy, array $states)
    {
        if ($occupancy->isPrevious() && $occupancy->address->isOutsideAustralia()) {
            return $states[$occupancy->application->primaryApplicant()->current_occupancy->address->state];
        }

        return data_get($states, $occupancy->address->state);
    }

    private function getGeneralWellbeingLivingExpenses(Expense $expense): int
    {
        return $this->getSharedLivingExpenseAmount(
            sharedCount: $expense->people->count(),
            sumLivingExpenses: $expense->sumLivingExpenseTypes([
                LivingExpenseType::GroceriesFoodAndAlcohol,
                LivingExpenseType::ClothingAndPersonalCare,
                LivingExpenseType::MedicalAndHealth,
                LivingExpenseType::RecreationAndEntertainment,
                LivingExpenseType::HolidaysAndTravel,
            ])
        );
    }

    private function getResidenceCostLivingExpenses(Expense $expense): int
    {
        return $this->getSharedLivingExpenseAmount(
            sharedCount: $expense->people->count(),
            sumLivingExpenses: $expense->sumLivingExpenseTypes([
                ...LivingExpenseType::propertyExpenses(),
                ...LivingExpenseType::utilitiesAndCommunications(),
            ])
        );
    }

    private function getTransportInsuranceLivingExpenses(Expense $expense): int
    {
        return $this->getSharedLivingExpenseAmount(
            sharedCount: $expense->people->count(),
            sumLivingExpenses: $expense->sumLivingExpenseTypes([
                ...LivingExpenseType::insurances(),
                ...LivingExpenseType::vehicleRunningCosts(),
                LivingExpenseType::PublicTransportAndParking,
            ])
        );
    }

    private function getOtherLivingExpenses(Expense $expense): int
    {
        return $this->getSharedLivingExpenseAmount(
            sharedCount: $expense->people->count(),
            sumLivingExpenses: $expense->sumLivingExpenseTypes([
                ...LivingExpenseType::education(),
                LivingExpenseType::Gambling,
                LivingExpenseType::PetCare,
                LivingExpenseType::FamilyMaintenance,
                LivingExpenseType::OtherGeneralLiving,
            ])
        );
    }
}
