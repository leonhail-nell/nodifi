<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Autopay\Enums;

enum CreditScoreRange: string
{
    case OverEightHundredFifty = '850+';

    case BetweenSevenHundredFiftyAndEightHundredFortyNine = '750-849';

    case BetweenSixHundredFiftyAndSevenHundredFortyNine = '650-749';

    case BetweenFiveHundredFiftyAndSixHundredFortyNine = '550-649';

    public static function fromCreditScore(int $creditScore): self
    {
        return match (true) {
            $creditScore >= 850 => self::OverEightHundredFifty,
            $creditScore >= 750 => self::BetweenSevenHundredFiftyAndEightHundredFortyNine,
            $creditScore >= 650 => self::BetweenSixHundredFiftyAndSevenHundredFortyNine,
            $creditScore >= 550 => self::BetweenFiveHundredFiftyAndSixHundredFortyNine,
            default => self::BetweenSixHundredFiftyAndSevenHundredFortyNine,
        };
    }
}
