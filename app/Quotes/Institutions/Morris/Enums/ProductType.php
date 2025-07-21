<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Morris\Enums;

enum ProductType: string
{
    case Streamline = 'Streamline';

    case Primary = 'Primary';

    case Premium = 'Premium';

    case PremiumPlus = 'Premium Plus';
}
