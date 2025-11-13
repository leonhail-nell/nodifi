<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Concerns\FormatsIntervals;
use App\Data\Data;
use App\Data\DateTuple;
use App\Data\KindData;
use App\Enums\Applications\NoIncomeReason;
use App\Enums\YesNo;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use DateTimeInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IncomeData extends Data
{
    use FormatsIntervals;

    public function __construct(
        public string $id,
        public ?KindData $kind,
        public ?IncomeSituation $situation,
        public ?DateTimeInterface $startDate,
        public ?DateTimeInterface $endDate,
        public ?string $dateRange,
        public string $duration,
        public bool $isMissingIncomePeriod,
        public ?Money $amount,
        public ?Frequency $period,
        public ?Money $monthlyAmount,
        public ?bool $isOnProbation,
        public ?EmploymentJobStatus $employmentStatus,
        public string $jobTitle,
        public string $businessName,
        public string $employerName,
        public string $abn,
        public ?AddressData $address,
        public string $natureOfBusiness,
        public ?bool $isGstRegistered,
        public ?DateTimeInterface $gstRegisteredDate,
        public string $contactPersonName,
        public string $contactPersonLandline,
        public string $contactPersonMobile,
        public ?Money $grossAnnualIncome,
        public ?Money $netMonthlyOvertimePay,
        public ?Money $netMonthlyBonuses,
        public ?Money $netMonthlyComission,
        public ?Money $netMonthlyWorkAllowance,
        public ?NoIncomeReason $noIncomeReason,
        public string $additionalComments,
        public string $otherBenefitDescritpion,
        public ?IncomeVerificationMethod $incomeVerificationMethod,
        public ?ReportingPeriod $reportingPeriod,
        public ?Money $revenue,
        public ?Money $depreciation,
        public ?Money $annualProfitBeforeTax,
        public ?Money $netStandardPay,
    ) {}

    public static function fromIncomeAndPerson(Income $income, Person $person): self
    {
        return new static(
            id: $income->id,
            kind: KindData::tryFrom($income->kind),
            situation: IncomeSituation::tryFromNull($income->income_situation),
            startDate: $income->start_date,
            endDate: $income->end_date,
            dateRange: filled($income->start_date)
                ? $income->start_date->format('d/m/Y').' - '.($income->end_date?->format('d/m/Y') ?? 'Current')
                : null,
            duration: self::toYearsMonths($income->duration),
            isMissingIncomePeriod: false,
            isOnProbation: YesNo::tryFromNull($income->employment_on_probation)?->toBoolean(),
            employmentStatus: EmploymentJobStatus::whenFilled($income->employment_job_status),
            jobTitle: $income->job_title ?: '',
            businessName: $income->business_name ?: '',
            employerName: $income->employer_name ?: '',
            abn: $income->abn ?: '',
            address: AddressData::tryFrom($income->address),
            natureOfBusiness: $income->nature_of_business ?: '',
            isGstRegistered: YesNo::tryFromNull($income->self_employed_gst_registered)?->toBoolean(),
            gstRegisteredDate: $income->self_employed_date_registered_gst,
            contactPersonName: $income->employment_contact_person ?: '',
            contactPersonLandline: $income->employment_contact_phone ?: '',
            contactPersonMobile: $income->contact_person_direct_mobile ?: '',
            amount: Money::make($income->income_amount),
            period: Frequency::tryFromNull($income->income_period),
            monthlyAmount: match (true) {
                IncomeSplit::make($income)->isSplit() && $person->isPrimaryApplicant() => IncomeSplit::make($income)->primarySplitMonthlyAmount(),
                IncomeSplit::make($income)->isSplit() && $person->isSecondaryPerson() => IncomeSplit::make($income)->secondarySplitMonthlyAmount(),
                default => $income->total_monthly_amount,
            },
            grossAnnualIncome: filled($income->gross_annual_income)
                ? Money::make($income->gross_annual_income)
                : null,
            netMonthlyOvertimePay: filled($income->overtime_pay_monthly_net)
                ? Money::make($income->overtime_pay_monthly_net)
                : null,
            netMonthlyBonuses: filled($income->bonus_monthly_net)
                ? Money::make($income->bonus_monthly_net)
                : null,
            netMonthlyComission: filled($income->commission_monthly_net)
                ? Money::make($income->commission_monthly_net)
                : null,
            netMonthlyWorkAllowance: filled($income->work_allowance_net_monthly)
                ? Money::make($income->work_allowance_net_monthly)
                : null,
            noIncomeReason: NoIncomeReason::tryFromNull($income->no_income_reason),
            additionalComments: $income->additional_notes ?: '',
            otherBenefitDescritpion: $income->other_benefit_description ?: '',
            incomeVerificationMethod: IncomeVerificationMethod::tryFromNull($income->income_verification_method),
            reportingPeriod: ReportingPeriod::tryFromNull($income->reporting_period),
            revenue: filled($income->revenue)
                ? Money::make($income->revenue)
                : null,
            depreciation: filled($income->depreciation)
                ? Money::make($income->depreciation)
                : null,
            annualProfitBeforeTax: filled($income->profit_before_tax_annual)
                ? Money::make($income->profit_before_tax_annual)
                : null,
            netStandardPay: filled($income->net_standard_pay)
                ? Money::make($income->net_standard_pay)
                : null,
        );
    }

    public static function fromDateTupleAndSituation(
        DateTuple $tuple,
        IncomeSituation $situation,
    ): self {
        return new self(
            id: '',
            kind: null,
            situation: $situation,
            startDate: $startDate = $tuple->startDate,
            endDate: $endDate = $tuple->endDate,
            dateRange: sprintf(
                '%s - %s',
                $startDate->format('d/m/Y'),
                $situation === IncomeSituation::current() || $situation === IncomeSituation::secondary() ? 'Current' : $endDate->format('d/m/Y')
            ),
            duration: self::toYearsMonths(
                $tuple->toInterval()
            ),
            isMissingIncomePeriod: true,
            amount: null,
            period: null,
            monthlyAmount: null,
            isOnProbation: null,
            employmentStatus: null,
            jobTitle: '',
            businessName: '',
            employerName: '',
            abn: '',
            address: null,
            natureOfBusiness: '',
            isGstRegistered: null,
            gstRegisteredDate: null,
            contactPersonName: '',
            contactPersonLandline: '',
            contactPersonMobile: '',
            grossAnnualIncome: null,
            netMonthlyOvertimePay: null,
            netMonthlyBonuses: null,
            netMonthlyComission: null,
            netMonthlyWorkAllowance: null,
            noIncomeReason: null,
            additionalComments: '',
            otherBenefitDescritpion: '',
            incomeVerificationMethod: null,
            reportingPeriod: null,
            revenue: null,
            depreciation: null,
            annualProfitBeforeTax: null,
            netStandardPay: null,
        );
    }
}
