<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class EmploymentType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\EmploymentType $employmentType;

    public ?string $employerName;

    public ?string $employerABN;

    public ?AddressType $employerAddress;

    public ?StartAndEndDatesType $startAndEndDates;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
