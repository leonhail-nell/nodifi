<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Enums\YesNo;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeSituation;
use DateTimeImmutable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IncomeData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $kind,
        public ?EmploymentJobStatus $employmentJobStatus,
        public string $jobTitle,
        public string $employerName,
        public ?DateTimeImmutable $startDate,
        public ?DateTimeImmutable $endDate,
        public ?int $estimatedTermInMonths,
        public ?MoneyData $netMonthlyAmount,
        public string $otherBenefitDescription,
        public string $incomeAdditionalComments,
        public string $address,
        public string $additionalNotes,
        public string $natureOfBusiness,
        public string $businessName,
        public ?IncomeSituation $incomeSituation,
        public bool $employmentOnProbation,
        public string $abn,
        public ?MoneyData $grossAnnualIncome,
        public string $incomePeriod,
        public ?MoneyData $netStandardPay,
        public ?MoneyData $overtimePayMonthlyNet,
        public ?MoneyData $bonusMonthlyNet,
        public ?MoneyData $commissionMonthlyNet,
        public ?MoneyData $workAllowanceNetMonthly,
        public string $noIncomeReason,
        public ?MoneyData $benefitAmount,
        public ?MoneyData $netIncome,
        public ?MoneyData $investmentIncome,
        public string $employmentContactPerson,
        public string $employmentContactPhone,
        public string $contactPersonDirectMobile,
        public ?DateTimeImmutable $selfEmployedDateRegisteredGst,
        public string $selfEmployedGstRegistered,
        public string $incomeVerificationMethod,
        public string $reportingPeriod,
        public ?MoneyData $revenue,
        public ?MoneyData $depreciation,
        public ?MoneyData $profitBeforeTaxAnnual,
        public ?int $primaryIncomeSplit,
    ) {
    }

    public static function fromIncome(Income $income): IncomeData
    {
        return new self(
            $income->id,
            KindData::tryFrom($income->kind),
            EmploymentJobStatus::tryFrom($income->employment_job_status),
            $income->job_title ?: '',
            $income->employer_name ?: '',
            $income->start_date ?: null,
            $income->end_date ?: null,
            $income->total_months ?: null,
            MoneyData::from($income->net_monthly_amount),
            $income->other_benefit_description ?: '',
            $income->income_additional_comments ?: '',
            $income->address?->fullAddress() ?: '',
            $income->additional_notes ?: '',
            $income->nature_of_business ?: '',
            $income->business_name ?: '',
            IncomeSituation::tryFrom($income->income_situation),
            YesNo::tryFrom($income->employment_on_probation ?: '')?->toBoolean() ?: false,
            $income->abn ?: '',
            MoneyData::from($income->gross_annual_income),
            $income->income_period ?: '',
            MoneyData::from($income->net_standard_pay),
            MoneyData::from($income->overtime_pay_monthly_net),
            MoneyData::from($income->bonus_monthly_net),
            MoneyData::from($income->commission_monthly_net),
            MoneyData::from($income->work_allowance_net_monthly),
            $income->no_income_reason ?: '',
            MoneyData::from($income->benefit_amount),
            MoneyData::from($income->net_income),
            MoneyData::from($income->investment_income),
            $income->employment_contact_person ?: '',
            $income->employment_contact_phone ?: '',
            $income->contact_person_direct_mobile ?: '',
            $income->self_employed_date_registered_gst ?: null,
            $income->self_employed_gst_registered ?: '',
            $income->income_verification_method ?: '',
            $income->reporting_period ?: '',
            MoneyData::from($income->revenue),
            MoneyData::from($income->depreciation),
            MoneyData::from($income->profit_before_tax_annual),
            $income->primary_income_split,
        );
    }
}
