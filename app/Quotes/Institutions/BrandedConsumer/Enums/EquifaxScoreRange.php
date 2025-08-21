<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedConsumer\Enums;

enum EquifaxScoreRange: string
{
    case GreaterThanSevenHundredFifty = '> 750';

    case GreaterThanSixHundred = '> 600';

    case GreaterThanFiveHundredFifty = '> 550';

    case GreaterThanOrEqualFiveHundred = '>= 550';

    case BfsPlus = 'BFS Plus';

    public static function fromCreditScore(int $creditScore): self
    {
        return match (true) {
            $creditScore > 750 => self::GreaterThanSevenHundredFifty,
            $creditScore === 0,
            $creditScore > 600 => self::GreaterThanSixHundred,
            $creditScore > 550 => self::GreaterThanFiveHundredFifty,
            default => self::GreaterThanOrEqualFiveHundred,
        };
    }
}
