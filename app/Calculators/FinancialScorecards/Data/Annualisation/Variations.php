<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data\Annualisation;

use App\Data\Data;

class Variations extends Data
{
    public function __construct(
        public ?string $price = '',
        public ?string $cogs = '',
        public ?string $overheads = '',
        public ?string $sales = '',
    ) {
    }
}
