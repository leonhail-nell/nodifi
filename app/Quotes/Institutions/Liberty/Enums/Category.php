<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Liberty\Enums;

enum Category: string
{
    case ConsumerRates = 'Consumer Rates';

    case ConsumerCommissionNaf = 'Consumer Commission - Percentage of NAF';

    case ConsumerCommissionScaling = 'Consumer Commission Scaling';
}
