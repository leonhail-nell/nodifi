<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum LivingArrangementType: string
{
    case Boarding = 'Boarding';

    case Caravan = 'Caravan';

    case NotSpecified = 'NotSpecified';

    case Other = 'Other';

    case OwnHome = 'OwnHome';

    case OwnHomeMortgage = 'OwnHomeMortgage';

    case Renting = 'Renting';

    case ToBePurchased = 'ToBePurchased';

    case WithParents = 'WithParents';
}
