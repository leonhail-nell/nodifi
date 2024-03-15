<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant;

use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Wisr\EmploymentStatus;
use App\Nodifi\Enum\Values\Lookups\Wisr\Industry;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Employment extends DataTransferObject
{
    public ?string $employerAreaCode;

    public ?string $employerMobile;

    public ?string $employerPhone;

    public ?string $employerPhoneExtension;

    public EmploymentStatus $employmentStatus;

    public ?CarbonInterface $endDate;

    public ?Industry $industry;

    public CarbonInterface $startDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'employmentStatus' => EmploymentStatus::from($parameters['employmentStatus']),
            'endDate' => ($end = $parameters['endDate'] ?? null) ? Date::parse($end) : null,
            'industry' => Industry::tryFrom($parameters['industry'] ?? null),
            'startDate' => Date::parse($parameters['startDate']),
        ]));
    }

    abstract public static function fromModel(Income $income): self;

    public static function fromPerson(Person $person): array
    {
        $currentHasThreeYears = ($person->incomes->filter->isCurrent()->first()->years >= 3);

        return $person->incomes
            ->sortByDesc('start_date')
            ->when(
                $currentHasThreeYears && $person->hasThreeYearsEmployment(),
                fn (Collection $collection) => $collection->reject(function ($income) {
                    return $income->isSecondaryNonEmployed()
                        || $income->isPrevious()
                        || $income->isNoIncome();
                })
            )
            ->map(fn (Income $income) => static::fromModel($income))
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'employmentStatus' => (string) $this->employmentStatus,
            'endDate' => $this->endDate?->format('m/Y'),
            'industry' => (string) $this->industry,
            'startDate' => $this->startDate->format('m/Y'),
        ]);
    }
}
