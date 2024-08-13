<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Address;
use App\Lenders\Integrations\Macquarie\Enum\EmploymentType;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\DataTransferObject\DataTransferObject;

final class Employment extends DataTransferObject
{
    public ?string $abn;

    public ?string $businessNum;

    public ?string $employerContactName;

    public ?Stringable $employerContactPhone;

    public ?string $employerName;

    public EmploymentType $employmentType;

    public ?string $occupation;

    public ?string $previousEmployerName;

    public int $previousYearsEmployed;

    public int $previousMonthsEmployed;

    public int $yearsEmployed;

    public int $monthsEmployed;

    public ?Address $employerAddress;

    public ?string $businessActivity;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'employmentType' => EmploymentType::from($parameters['employmentType']),
            'employerContactPhone' => Str::of($parameters['employerContactPhone'])->toAustralianPhoneNumber(),
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        $current = $person->incomes->first->isCurrent();
        $previous = $person->incomes->first->isPrevious();

        return new self([
            'abn' => $current->abn,
            'businessNum' => $current->acn,
            'employerContactName' => $current->employment_contact_person,
            'employerContactPhone' => $current->employer_contact_phone,
            'employerName' => $current->employer_name,
            'employmentType' => EmploymentType::fromNodifi($current->employment_job_status) ?: EmploymentType::selfEmployedContractor(),
            'occupation' => $current->job_title ?: $person?->parentParts->first()->kind?->name,
            'previousEmployerName' => $previous?->employer_name,
            'previousYearsEmployed' => $previous?->years ?: 0,
            'previousMonthsEmployed' => $previous?->months ?: 0,
            'yearsEmployed' => $current->years,
            'monthsEmployed' => $current->months,
            'employerAddress' => self::getEmployerAddress($current),
            'businessActivity' => $current->nature_of_business ?: $current->kind?->name,
        ]);
    }

    private static function getEmployerAddress($income): ?Address
    {
        return (EmploymentType::fromNodifi($income->employment_job_status)?->equals(EmploymentType::other()))
            ? null
            : Address::fromAddress($income->address ?: $income->application->primaryBusiness()?->address);
    }

    public function toArray(): array
    {
        return collect(
            DataHelpers::arrayKeysToCase(array_merge(parent::toArray()), 'snake')
        )
            ->unless(! is_null($this->employerAddress), fn (Collection $fields) => $fields->except('employer_address'))
            ->toArray();
    }
}
