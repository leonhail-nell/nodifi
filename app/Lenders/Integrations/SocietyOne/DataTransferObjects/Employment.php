<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\EmploymentType;
use App\Models\Application\Application;
use Illuminate\Support\Arr;

class Employment extends SubmitApplicationRequest
{
    public int $currentEmploymentTimeMonths;

    public int $currentEmploymentTimeYears;

    public EmploymentType $employmentType;

    public string $occupation;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'employmentType' => EmploymentType::from(Arr::get($parameters, 'employmentType')),
        ]));
    }

    public static function fromModel(Application $application): self
    {
        $primaryPerson = $application->getPrimaryPerson();
        $currentIncome = ProxyHelpers::getCurrentIncome($primaryPerson->incomes);

        return new static([
            'occupation' => data_get($currentIncome, 'lender_society_one_occupation'),
            'employmentType' => EmploymentType::fromNodifi($currentIncome->employment_job_status) ?: EmploymentType::unemployed(),
            'currentEmploymentTimeYears' => $currentIncome->years,
            'currentEmploymentTimeMonths' => $currentIncome->months,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'employmentType' => (string) $this->employmentType,
        ]);
    }
}
