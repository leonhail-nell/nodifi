<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedConsumer\Enums;

enum EquifaxScoreRange: string
{
    case UltraPrime = '>= 990';

    case TierOne = '>= 800';

    case TierTwo = '>= 600';

    case TierThree = '>= 550';

    case TierFour = '>= 400';

    case BfsPlus = 'BFS Plus';

    public static function fromCreditScore(int $creditScore): self
    {
        return match (true) {
            $creditScore > 989 => self::UltraPrime,
            $creditScore > 799 => self::TierOne,
            $creditScore === 0,
            $creditScore > 599 => self::TierTwo,
            $creditScore > 549 => self::TierThree,
            default => self::TierFour,
        };
    }
}
