<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Casts\SpatieEnumCast;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Spatie\LaravelData\Attributes\WithCast;

final class AccountInsight extends Insight
{
    public function __construct(
        #[WithCast(SpatieEnumCast::class)]
        public ?Liability $liability = null,
        #[WithCast(SpatieEnumCast::class)]
        public ?FinancialInstitution $financialInstitution = null,
        public ?string $otherFinancialInstitution = null,
        public ?float $amount = null,
        public ?string $currencyCode = null,
    ) {}
}
