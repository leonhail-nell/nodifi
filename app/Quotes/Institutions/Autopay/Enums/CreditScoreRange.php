<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Autopay\Enums;

enum CreditScoreRange: string
{
    case Excellent = '800+';

    case VeryGood = '650-799';

    case Good = '550-649';

    case Poor = '400-549';

    public static function fromCreditScore(int $creditScore): self
    {
        return match (true) {
            $creditScore >= 800 => self::Excellent,
            $creditScore >= 650 => self::VeryGood,
            $creditScore >= 550 => self::Good,
            $creditScore >= 400 => self::Poor,
            default => self::Good,
        };
    }
}
