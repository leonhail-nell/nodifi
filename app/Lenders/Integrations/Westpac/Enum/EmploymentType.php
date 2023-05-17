<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum EmploymentType: string implements HasLabel
{
    use Labellable;

    case FullTime = 'FullTime';

    case PartTime = 'PartTime';

    case SelfEmployed = 'SelfEmployed';

    case Contractor = 'Contractor';

    case Temporary = 'Temporary';

    case Unemployed = 'Unemployed';

    case Retired = 'Retired';

    case Student = 'Student';

    case Other = 'Other';

    public function label(): string
    {
        return match ($this) {
            static::FullTime => 'Full Time',
            static::PartTime => 'Part Time',
            static::SelfEmployed => 'Self Employed',
            static::Contractor => 'Contractor',
            static::Temporary => 'Temporary',
            static::Unemployed => 'Unemployed',
            static::Retired => 'Retired',
            static::Student => 'Student',
            static::Other => 'Other',
            default => $this->value
        };
    }
}
