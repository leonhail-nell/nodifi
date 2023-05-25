<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class MaritalStatusType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\MaritalStatus\MaritalStatusName $maritalStatusName;

    public ?string $maritalStatusDesc;

    public ?CarbonInterface $changeDate;

    public ?string $reference;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
