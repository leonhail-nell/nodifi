<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Transmission: string implements HasLabel
{
    use Labellable;

    case Automatic = 'Automatic';

    case Manual = 'Manual';

    case ConstantlyVariable = 'ConstantlyVariable';

    case SequentialManual = 'SequentialManual';

    case AutoSingleClutch = 'AutoSingleClutch';

    case SportsAutomatic = 'SportsAutomatic';

    public function label(): string
    {
        return match ($this) {
            self::Automatic => 'Automatic',
            self::Manual => 'Manual',
            self::ConstantlyVariable => 'Constantly Variable',
            self::SequentialManual => 'Sequential Manual',
            self::AutoSingleClutch => 'Auto single Clutch',
            self::SportsAutomatic => 'Sports Automatic', // @phpstan-ignore-line
            default => $this->value
        };
    }
}
