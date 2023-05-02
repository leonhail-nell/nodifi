<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Employments\Employer;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Consumer\EmploymentType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IncomeStatus;
use App\Models\Application\Income;
use Illuminate\Support\Arr;

final class Employment extends DataTransferObject
{
    public Employer $employer;

    public string $employmentId;

    public ?string $occupation;

    public IncomeStatus $status;

    public int $timeAtEmploymentInMonths;

    public EmploymentType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'employmentId' => (string) $parameters['employmentId'],
            'type' => EmploymentType::fromNodifi(Arr::get($parameters, 'type')),
            'status' => IncomeStatus::fromNodifi(Arr::get($parameters, 'status')),
        ]));
    }

    public static function fromModel(Income $income): self
    {
        return new self([
            'employmentId' => $income->id,
            'type' => $income->employment_job_status,
            'status' => $income->income_situation,
            'occupation' => $income->lender_pepper_occupation,
            'timeAtEmploymentInMonths' => $income->period_in_months,
            'employer' => Employer::fromModel($income),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'employer',
            'timeAtEmploymentInMonths',
        ]);
    }
}
