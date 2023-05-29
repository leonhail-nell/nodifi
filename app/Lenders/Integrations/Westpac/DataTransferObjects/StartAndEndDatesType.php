<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use Carbon\CarbonInterface;

final class StartAndEndDatesType extends DataTransferObject
{
    public string $UniqueID;

    public ?CarbonInterface $startDate;

    public ?CarbonInterface $endDate;

    public ?YesNo $currentDate;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
