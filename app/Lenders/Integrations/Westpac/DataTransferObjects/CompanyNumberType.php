<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use Carbon\CarbonInterface;

final class CompanyNumberType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $ABN;

    public ?string $ABRN;

    public ?string $ACN;

    public ?string $ABNACN;

    public ?CarbonInterface $dateABNRegistered;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
