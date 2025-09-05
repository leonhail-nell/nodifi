<?php

declare(strict_types=1);

namespace App\Quotes\Enums;

use App\Enums\Concerns\TriesFromNull;

enum EmploymentType: string
{
    use TriesFromNull;

    case FullTime = 'Full-Time';

    case PartTime = 'Part-Time';

    case Casual = 'Casual';

    case SelfEmployedSoleTrader = 'Self Employed - Sole Trader';

    case SelfEmployedCompany = 'Self Employed - Company';

    public function isFullTime(): bool
    {
        return $this === self::Casual;
    }
    
    public function isPartTime(): bool
    {
        return $this === self::PartTime;
    }
    
    public function isCasual(): bool
    {
        return $this === self::Casual;
    }

    public function isSelfEmployed(): bool
    {
        return in_array($this, [
            self::SelfEmployedCompany,
            self::SelfEmployedSoleTrader,
        ]);
    }
}
