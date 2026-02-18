<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraConsumer\Enums;

enum CreditScore: string
{
    case Excellent = '833-1200';

    case VeryGood = '726-832';

    case Good = '622-725';

    case Fair = '510-621';

    case Poor = '401-509';

    case VeryPoor = '0-400';

    case Bankrupt = 'Bankrupt';
}
