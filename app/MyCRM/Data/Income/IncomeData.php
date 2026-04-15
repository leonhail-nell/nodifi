<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Income;

use App\MyCRM\Data;
use App\MyCRM\Data\OwnerData;
use App\MyCRM\Enums\Frequency;

final class IncomeData extends Data
{
    /**
     * @param  OwnerData[]  $ownership
     */
    public function __construct(
        public readonly int $familyId,
        public readonly int $incomeTypeId,
        public readonly Frequency $frequency,
        public readonly array $ownership,
        public readonly int $amount = 0,
        public readonly string $description = '',
    ) {}
}
