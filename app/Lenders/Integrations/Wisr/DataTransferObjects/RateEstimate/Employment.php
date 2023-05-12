<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Employment as BaseEmployment;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\Lookups\Wisr\EmploymentStatus;
use App\Nodifi\Enum\Values\Lookups\Wisr\Industry;
use App\Nodifi\Enum\Values\Lookups\Wisr\Occupation;

final class Employment extends BaseEmployment
{
    public ?string $employerName;

    public ?Occupation $occupation;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'employerName' => $parameters['employerName'] ?? null,
            'occupation' => Occupation::tryFrom($parameters['occupation'] ?? null),
        ]));
    }

    public static function fromModel(Income $income): self
    {
        return new self([
            'employerName' => $income->entityName(),
            'employerPhone' => $income->employment_contact_phone ?: $income->contact_person_direct_mobile,
            'employmentStatus' => EmploymentStatus::fromNodifi($income->employment_job_status),
            'endDate' => $income->end_date,
            'industry' => Industry::tryFrom($income->lender_wisr_industry),
            'occupation' => Occupation::from($income->lender_wisr_occupation),
            'startDate' => $income->start_date,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'occupation' => (string) $this->occupation,
        ]);
    }
}
