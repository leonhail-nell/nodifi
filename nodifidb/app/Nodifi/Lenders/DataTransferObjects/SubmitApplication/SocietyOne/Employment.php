<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\EmploymentType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;
use Illuminate\Support\Arr;

class Employment extends SocietyOneSubmitApplicationRequest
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
            'employmentType' => static::employmentJobStatus($primaryPerson, $currentIncome),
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
