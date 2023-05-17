<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\HospitalityFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case Spa = 'Spa';

    case Salon = 'Salon';

    case Kitchen = 'Kitchen';

    case Gaming = 'Gaming';

    case OtherHospitalityAndLeisure = 'OtherHospitalityAndLeisure';

    public function label(): string
    {
        return match ($this) {
            static::Spa => 'Spa',
            static::Salon => 'Salon',
            static::Kitchen => 'Kitchen',
            static::Gaming => 'Gaming',
            static::OtherHospitalityAndLeisure => 'Other',
            default => $this->value
        };
    }
}
