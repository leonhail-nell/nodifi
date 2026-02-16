<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial\Enums;

enum AssetType: string
{
    case Primary = 'Primary';

    case Secondary = 'Secondary';

    case Tertiary = 'Tertiary';
}
