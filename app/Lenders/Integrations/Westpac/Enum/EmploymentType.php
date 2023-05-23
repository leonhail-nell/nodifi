<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\EmploymentJobStatus;

enum EmploymentType: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case FullTime = 'FullTime';

    case PartTime = 'PartTime';

    case SelfEmployed = 'SelfEmployed';

    case Contractor = 'Contractor';

    case Temporary = 'Temporary';

    case Unemployed = 'Unemployed';

    case Retired = 'Retired';

    case Student = 'Student';

    case Other = 'Other';

    public static function map(): array
    {
        return [
            EmploymentJobStatus::fullTime()->value => static::FullTime->value,
            EmploymentJobStatus::partTime()->value => static::PartTime->value,
            EmploymentJobStatus::casual()->value => static::Temporary->value,
            EmploymentJobStatus::contract()->value => static::Contractor->value,
            EmploymentJobStatus::selfEmployedSoleTrader()->value => static::SelfEmployed->value,
            EmploymentJobStatus::selfEmployedCompany()->value => static::SelfEmployed->value,
            EmploymentJobStatus::selfEmployedOther()->value => static::SelfEmployed->value,
            EmploymentJobStatus::notGainFullyEmployed()->value => static::Unemployed->value,
            EmploymentJobStatus::otherIncome()->value => static::Other->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return EmploymentJobStatus::class;
    }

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
