<?php

namespace App\Lenders\Integrations\NowFinance;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Lenders\CommonHelper;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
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

            $occupancies = $applicant->occupancies()->get()->sortByDesc('start_date');
            $curr_occupancy = $this->getCurrentOccupancy($applicant->occupancies()->get());
            $curr_income = $this->getCurrentIncome($applicant->incomes()->get());
            $addresses = $this->getAddresses($occupancies, $enums, $prefix);

            $details = [
                $prefix.'first_name' => $applicant->first_name,
                $prefix.'middle_name' => $applicant->middle_name,
                $prefix.'last_name' => $applicant->last_name,
                $prefix.'dob' => $applicant->date_of_birth->format('Y-m-d'),
                $prefix.'gender' => data_get($enums, "gender.{$applicant->gender}"),
                $prefix.'mobile_phone' => $applicant->mobile_phone,
                $prefix.'email' => $applicant->email,

                $prefix.'residential_status' => data_get($enums, "residential_status.{$curr_occupancy->residential_situation}"),
                $prefix.'marital_status' => data_get($enums, "marital_status.{$applicant->marital_status}"),
                $prefix.'dependents' => $applicant->number_of_dependants,
                $prefix.'employment_status' => data_get($enums, "employment_status.{$curr_income->employment_job_status}") ?? 'other',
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

    public function getNumberOfDebts($loan_purpose, $liabilities)
    {
        if ($loan_purpose == 'Debt Consolidation') {
            return $liabilities->where('to_be_paid_out', 'Yes')->count();
        }

        return 0;
    }

    public function getDebtsDetails($liabilities)
    {
        return $liabilities->filter->isToBePaidOut()
            ->values()
            ->mapWithKeys(fn (Liability $liability, int $key) => [
                'debt_payee_'.($key = ++$key) => $liability->kind->name,
                'debt_amount_'.($key) => Money::make($liability->amount_owing)->toDecimal(),
            ])->all();
    }

    public function getApplicantEmployerDetails($applicants, $enums)
    {
        $applicantEmployerDetails = [];
        foreach ($applicants as $applicant) {
            $prefix = $applicant->isPrimaryApplicant() ? '' : 'partner_';
            $incomes = $applicant->incomes->sortByDesc('start_date');

            $employerIncomeDetails = $this->getEmployerIncomeDetails($incomes, $enums, $prefix);

            $currentIncome = $incomes->first->isCurrent();
            $previousIncome = $incomes->first->isPrevious();

            $details = [
                $prefix.'duration_months' => $currentIncome?->start_date?->diffInMonths($currentIncome->end_date) ?: 1,
                $prefix.'previous_duration_months' => $previousIncome?->start_date?->diffInMonths($previousIncome->end_date),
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

        foreach ($incomes as $income) {
            $employmentStatus = data_get($enums, "employment_status.{$income->employment_job_status}") ?? 'other';
            $situation = ($income->income_situation == 'Previous') ? 'previous_' : '';
            $incomePeriod = Frequency::monthly()->value;

            if ($employmentStatus == 'other') {
                $details[$prefix.$situation.'other_employment_description'] = $income->kind->name;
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

            if (in_array($income->income_kind, [Income::PAYGEmployment(), Income::selfEmployed()])) {
                $details[$prefix.$situation.'job_description'] = $income->job_title ?: '';
                $details[$prefix.$situation.'employer_name'] = $income->employer_name ?: '';
                $details[$prefix.$situation.'employment_status'] = $employmentStatus;

                if ($employmentStatus == 'self_employed') {
                    $details[$prefix.$situation.'employer_australian_business_number'] = Str::replace(' ', '', $income->abn);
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
        $details = [
            'general_wellbeing' => 0,
            'residence_cost' => 0,
            'transport_insurance' => 0,
            'other_living_expenses' => 0,
            'monthly_rental_repayments' => 0,

        ];

        foreach ($expenses as $expense) {
            $details['general_wellbeing'] += ($expense->living_food_and_clothing + $expense->living_lifestyle + $expense->living_insurance);

            $details['residence_cost'] += ($expense->living_utilities_and_rates + $expense->living_tv_and_communications);

            $details['transport_insurance'] += $expense->living_transport;

            $details['other_living_expenses'] += ($expense->living_child_care_fees + $expense->living_family_maintenance + $expense->living_education + $expense->living_other_living_expenses);

            if (in_array($expense->kind->name, $enums['monthly_rental_repayments'])) {
                $details['monthly_rental_repayments'] += $expense->payment_amount;
            }
        }

        return collect($details)->map(fn ($expense) => (int) round($expense))->toArray();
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
            if (in_array($liability->kind->name, $enums['mortgage_repayment_periodic_amount'])) {
                $expenses = $liability->expenses()->pluck('payment_amount')->toArray();
                $details['mortgage_repayment_periodic_amount'] += array_sum($expenses);
            }

            if (in_array($liability->kind->name, $enums['credit_card_limit'])) {
                $details['credit_card_limit'] += $liability->credit_limit;
            }

            if (in_array($liability->kind->name, $enums['credit_card_balance'])) {
                $details['credit_card_balance'] += $liability->amount_owing;
            }

            if (in_array($liability->kind->name, $enums['other_loan_repayment_periodic_amount'])) {
                $expenses = $liability->expenses()->pluck('payment_amount')->toArray();
                $details['other_loan_repayment_periodic_amount'] += array_sum($expenses);
            }

            if (in_array($liability->kind->name, $enums['other_loan_current_balance'])) {
                $details['other_loan_current_balance'] += $liability->amount_owing;
            }

            if (in_array($liability->kind->name, $enums['mortgage_current_balance'])) {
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
        $excludedFields = ['id', 'application_id', 'location_id', 'created_at', 'updated_at'];

        $addresses[$prefix.'length_residence'] = $this->getLengthResidence($occupancies);

        $occupancies = $occupancies->take(2);

        foreach ($occupancies as $occupancy) {
            if ($occupancy->occupancy_situation == 'Current') {
                $address = $occupancy->address->makeHidden($excludedFields);
                $fullAddress = implode(' ', $address->toArray());
                $street_type = in_array(strtoupper($address->street_type), $enums['street']) ? strtoupper($address->street_type) : 'STREET';
                $country = ! empty($enums['state'][$address->state]) ? 'australia' : null;

                $currAddresses = [
                    $prefix.'address' => $fullAddress,
                    $prefix.'current_unit_number' => '',
                    $prefix.'current_street_number' => $address->street_number,
                    $prefix.'current_street_name' => $address->street_name,
                    $prefix.'current_street_type' => $street_type,
                    $prefix.'current_postcode' => $address->postcode,
                    $prefix.'current_suburb' => $address->suburb,
                    $prefix.'current_state' => $enums['state'][$address->state],
                    $prefix.'current_country' => $country,
                ];

                $addresses = array_merge($addresses, $currAddresses);
            } else {
                // NOTE: gets the recently previous address
                $address = $occupancy->address->makeHidden($excludedFields);
                $fullAddress = implode(' ', $address->toArray());
                $street_type = in_array(strtoupper($address->street_type), $enums['street']) ? strtoupper($address->street_type) : 'STREET';

                $prevAddresses = [
                    $prefix.'previous_address' => $fullAddress,
                    $prefix.'previous_unit_number' => '',
                    $prefix.'previous_street_number' => $address->street_number,
                    $prefix.'previous_street_name' => $address->street_name,
                    $prefix.'previous_street_type' => $street_type,
                    $prefix.'previous_postcode' => $address->postcode,
                    $prefix.'previous_suburb' => $address->suburb,
                    $prefix.'previous_state' => $enums['state'][$address->state],
                    $prefix.'previous_country' => $address->country,
                ];

                $addresses = array_merge($addresses, $prevAddresses);
            }
        }

        return $addresses;
    }

    public function getLengthResidence($occupancies)
    {
        $termCurrentResidential = ProxyHelpers::getTermCurrentResidential($occupancies);
        $termPreviousResidential = ProxyHelpers::getTermPreviousResidential($occupancies);

        return $termCurrentResidential + $termPreviousResidential;
    }

    public function getMonthlyPayment($repaymentFrequency, $repaymentAmount)
    {
        if ($repaymentFrequency == 'weekly') {
            return ($repaymentAmount * 52) / 12;
        } elseif ($repaymentFrequency == 'fortnightly') {
            return ($repaymentAmount * 26) / 12;
        }
    }
}
