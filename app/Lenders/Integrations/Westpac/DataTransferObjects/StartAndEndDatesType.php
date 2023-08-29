<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use Carbon\CarbonInterface;

final class StartAndEndDatesType extends DataTransferObject
{
    public ?CarbonInterface $startDate;

    public ?CarbonInterface $endDate;

    public ?YesNo $currentDate;

    public static function fromIncome(Income $income): self
    {
        return new self([
            'startDate' => $income->start_date,
            'endDate' => $income->end_date,
        ]);
    }

    public static function fromOccupancy(Occupancy $occupancy): self
    {
        return new self([
            'startDate' => $occupancy->start_date,
            'endDate' => $occupancy->end_date,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(array_merge(parent::toArray(), [
            'StartDate' => $this->startDate?->format('j/n/Y'),
            'EndDate' => $this->endDate?->format('j/n/Y'),
        ])));
    }
}
