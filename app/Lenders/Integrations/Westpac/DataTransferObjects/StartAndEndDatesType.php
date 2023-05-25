<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class StartAndEndDatesType extends DataTransferObject
{
    public string $UniqueID;

    public ?CarbonInterface $startDate;

    public ?CarbonInterface $endDate;

    public ?Enum\YesNo $currentDate;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
