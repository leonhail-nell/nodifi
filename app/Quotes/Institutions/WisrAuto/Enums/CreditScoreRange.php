<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\WisrAuto\Enums;

enum CreditScoreRange: string
{
    case OverFourHundredFifty = '450 Plus';

    case OverSevenHundredThirty = '730 Plus';

    case FiveHundredFourtyToSevenHundredTwentyNine = '540-729';

    case FourHundredFiftyToFiveHundredThirtyNine = '450-539';

    case ThreeHundredFiftyToFourHundredFortyNine = '350-449';

    public static function fromCreditScore(int $creditScore): ?self
    {
        return match (true) {
            $creditScore >= 730 => self::OverSevenHundredThirty,
            $creditScore === 0,
            $creditScore >= 540 => self::FiveHundredFourtyToSevenHundredTwentyNine,
            $creditScore >= 450 => self::FourHundredFiftyToFiveHundredThirtyNine,
            $creditScore >= 350 => self::ThreeHundredFiftyToFourHundredFortyNine,
            default => null,
        };
    }
}
