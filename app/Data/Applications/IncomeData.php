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
        public readonly string $id,
        public readonly ?KindData $kind,
        public readonly ?EmploymentJobStatus $employmentJobStatus,
        public readonly string $jobTitle,
        public readonly string $employerName,
        public readonly ?DateTimeImmutable $startDate,
        public readonly ?DateTimeImmutable $endDate,
        public readonly ?int $estimatedTermInMonths,
        public readonly ?MoneyData $netMonthlyAmount,
        public readonly string $otherBenefitDescription,
        public readonly string $incomeAdditionalComments,
        public readonly string $address,
        public readonly string $additionalNotes,
        public readonly string $natureOfBusiness,
        public readonly string $businessName,
        public readonly ?IncomeSituation $incomeSituation,
        public readonly bool $employmentOnProbation,
        public readonly string $abn,
        public readonly ?MoneyData $grossAnnualIncome,
        public readonly string $incomePeriod,
        public readonly ?MoneyData $netStandardPay,
        public readonly ?MoneyData $overtimePayMonthlyNet,
        public readonly ?MoneyData $bonusMonthlyNet,
        public readonly ?MoneyData $commissionMonthlyNet,
        public readonly ?MoneyData $workAllowanceNetMonthly,
        public readonly string $noIncomeReason,
        public readonly ?MoneyData $benefitAmount,
        public readonly ?MoneyData $netIncome,
        public readonly ?MoneyData $investmentIncome,
        public readonly string $employmentContactPerson,
        public readonly string $employmentContactPhone,
        public readonly string $contactPersonDirectMobile,
        public readonly ?DateTimeImmutable $selfEmployedDateRegisteredGst,
        public readonly string $selfEmployedGstRegistered,
        public readonly string $incomeVerificationMethod,
        public readonly string $reportingPeriod,
        public readonly ?MoneyData $revenue,
        public readonly ?MoneyData $depreciation,
        public readonly ?MoneyData $profitBeforeTaxAnnual,
        public readonly ?int $primaryIncomeSplit,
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
