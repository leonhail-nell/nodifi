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
            EmploymentJobStatus::fullTime()->value => self::FullTime->value,
            EmploymentJobStatus::partTime()->value => self::PartTime->value,
            EmploymentJobStatus::casual()->value => self::Temporary->value,
            EmploymentJobStatus::contract()->value => self::Contractor->value,
            EmploymentJobStatus::selfEmployedSoleTrader()->value => self::SelfEmployed->value,
            EmploymentJobStatus::selfEmployedCompany()->value => self::SelfEmployed->value,
            EmploymentJobStatus::selfEmployedOther()->value => self::SelfEmployed->value,
            EmploymentJobStatus::notGainFullyEmployed()->value => self::Unemployed->value,
            EmploymentJobStatus::otherIncome()->value => self::Other->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return EmploymentJobStatus::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::FullTime => 'Full Time',
            self::PartTime => 'Part Time',
            self::SelfEmployed => 'Self Employed',
            self::Contractor => 'Contractor',
            self::Temporary => 'Temporary',
            self::Unemployed => 'Unemployed',
            self::Retired => 'Retired',
            self::Student => 'Student',
            self::Other => 'Other',
            default => $this->value
        };
    }
}
