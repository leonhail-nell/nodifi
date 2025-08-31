<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AlexBank\Enums;

enum ComprehensiveCreditScoreRange: string
{
    case OverNineHundredFiftyOne = '951 - PLUS';

    case NineHundredOneToNineHundredFifty = '901 - 950';

    case EightHundredFiftyOneToNineHundred = '851 - 900';

    case EightHundredOneToEightHundredFifty = '801 - 850';

    case SevenHundredFiftyOneToEightHundred = '751 - 800';

    case SevenHundredOneToSevenHundredFifty = '701 - 750';

    case SixHundredFiftyOneToSevenHundred = '651 - 700';

    case SixHundredOneToSixHundredFifty = '601 - 650';

    public static function fromCreditScore(int $creditScore): self
    {
        return match (true) {
            $creditScore > 950 => self::OverNineHundredFiftyOne,
            $creditScore > 900 => self::NineHundredOneToNineHundredFifty,
            $creditScore > 850 => self::EightHundredFiftyOneToNineHundred,
            $creditScore > 800 => self::EightHundredOneToEightHundredFifty,
            $creditScore > 750 => self::SevenHundredFiftyOneToEightHundred,
            $creditScore > 700 => self::SevenHundredOneToSevenHundredFifty,
            $creditScore > 650 => self::SixHundredFiftyOneToSevenHundred,
            $creditScore > 600 => self::SixHundredOneToSixHundredFifty,
            default => self::SixHundredFiftyOneToSevenHundred,
        };
    }
}
