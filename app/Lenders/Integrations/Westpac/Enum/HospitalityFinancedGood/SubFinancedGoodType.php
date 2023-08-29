<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\HospitalityFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;

enum SubFinancedGoodType: string implements HasLabel, SubFinancedGoodTypeContract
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
            self::Spa => 'Spa',
            self::Salon => 'Salon',
            self::Kitchen => 'Kitchen',
            self::Gaming => 'Gaming',
            self::OtherHospitalityAndLeisure => 'Other',
            default => $this->value
        };
    }
}
