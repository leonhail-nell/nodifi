<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Employment as BaseEmployment;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\Lookups\Wisr\EmploymentStatus;
use App\Nodifi\Enum\Values\Lookups\Wisr\Frequency;
use App\Nodifi\Enum\Values\Lookups\Wisr\Industry;
use App\Nodifi\Enum\Values\Lookups\Wisr\Occupation;
use App\Nodifi\Money\Money;

final class Employment extends BaseEmployment
{
    public string $employerName;

    public ?Money $incomeAmount;

    public ?Frequency $incomeFrequency;

    public ?bool $isCurrent;

    public ?bool $isPrimaryIncome;

    public Occupation $occupation;

    public int $totalMonths;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'incomeAmount' => Money::make($parameters['incomeAmount'] ?? null),
            'incomeFrequency' => Frequency::tryFrom($parameters['incomeFrequency'] ?? null),
            'occupation' => Occupation::from($parameters['occupation']),
        ]));
    }

    public static function fromModel(Income $income): self
    {
        return new self([
            'employerName' => $income->entityName(),
            'employerPhone' => $income->contact_phone,
            'employmentStatus' => EmploymentStatus::fromNodifi($income->employment_job_status),
            'endDate' => $income->end_date,
            'incomeAmount' => $income->isEmployed()
                ? $income->gross_annual_income
                : $income->net_monthly_amount,
            'incomeFrequency' => $income->isEmployed()
                ? Frequency::annual()
                : Frequency::monthly(),
            'industry' => $income->isEmployed()
                ? Industry::tryFrom($income->lender_wisr_industry)
                : Industry::homeDuties(),
            'isCurrent' => $income->isCurrent(),
            'isPrimaryIncome' => $income->isCurrent(),
            'occupation' => $income->isEmployed()
                ? Occupation::from($income->lender_wisr_occupation)
                : Occupation::homeDuties(),
            'startDate' => $income->start_date,
            'totalMonths' => $income->months_active,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'incomeAmount' => (string) $this->incomeAmount->toFloat(),
            'incomeFrequency' => (string) $this->incomeFrequency,
            'occupation' => (string) $this->occupation,
        ]);
    }
}
