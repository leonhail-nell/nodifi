<?php

declare(strict_types=1);

namespace App\Autograb\Enums;

enum Facet: string
{
    case Year = 'year';

    case Make = 'make';

    case Model = 'model';

    case Badge = 'badge';

    case Series = 'series';

    case Transmission = 'transmission';

    case Body = 'body';

    case BodyStyle = 'body_style';

    case Fuel = 'fuel';

    case Engine = 'engine';

    case Wheelbase = 'wheelbase';
}
