<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Commercial;

enum Title: string
{
    case director = 'Director';

    case secretary = 'Secretary';

    case treasurer = 'Treasurer';

    case other = 'Other';
}
