<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Dynamoney\Enums;

use App\Enums\Concerns\TriesFromNull;

enum Category: string
{
    use TriesFromNull;

    case TierOne = 'Tier 1';

    case TierTwo = 'Tier 2';

    case TierThree = 'Tier 3';

    case TierFour = 'Tier 4';

    public function isTierOneOrTierTwo(): bool
    {
        return in_array($this, [
            self::TierOne,
            self::TierTwo,
        ]);
    }

    public function isTierThreeOrTierFour(): bool
    {
        return in_array($this, [
            self::TierThree,
            self::TierFour,
        ]);
    }

    public function isTierOne(): bool
    {
        return $this === self::TierOne;
    }

    public function isTierTwo(): bool
    {
        return $this === self::TierTwo;
    }

    public function isTierThree(): bool
    {
        return $this === self::TierThree;
    }

    public function isTierFour(): bool
    {
        return $this === self::TierFour;
    }
}
