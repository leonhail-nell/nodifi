<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application\Income;
use Carbon\CarbonInterface;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Date;
use InvalidArgumentException;

final readonly class DateTuple
{
    public function __construct(
        public CarbonInterface $startDate,
        public CarbonInterface $endDate,
    ) {}

    public static function fromDates(CarbonInterface $startDate, CarbonInterface $endDate): self
    {
        return new self(
            startDate: $startDate,
            endDate: $endDate,
        );
    }

    public static function fromIncome(Income $income): self
    {
        $endDate = $income->isCurrent() || $income->isSecondary()
            ? Date::now()
            : $income->end_date;

        return self::fromDates(
            startDate: $income->start_date ?? throw new InvalidArgumentException('Income start date cannot be null'),
            endDate: $endDate ?? throw new InvalidArgumentException('Income end date cannot be null'),
        );
    }

    public function toInterval(): ?CarbonInterval
    {
        return CarbonInterval::make($this->startDate->diff($this->endDate));
    }
}
