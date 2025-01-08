<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

enum FacilityType: string
{
    case New = 'New';

    case Existing = 'Existing';

    case ExistingToBeUpdated = 'Existing to be Updated';

    case ExistingToBePaidOut = 'Existing to be Paid Out';
}
