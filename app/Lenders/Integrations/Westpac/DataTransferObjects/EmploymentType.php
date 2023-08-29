<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Income;
use App\Nodifi\ModelStore;

final class EmploymentType extends DataTransferObject
{
    public ?Enum\EmploymentType $employmentType;

    public ?string $employerName;

    public ?string $employerABN;

    public ?AddressType $employerAddress;

    public ?StartAndEndDatesType $startAndEndDates;

    public static function fromIncome(Income $income): self
    {
        return new self([
            'UniqueID' => ModelStore::remember($income),
            'employmentType' => Enum\EmploymentType::fromNodifi($income->employment_job_status),
            'employerName' => $income->entityName(),
            'employerABN' => $income->abn,
            'employerAddress' => AddressType::fromIncome($income),
            'startAndEndDates' => StartAndEndDatesType::fromIncome($income),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
