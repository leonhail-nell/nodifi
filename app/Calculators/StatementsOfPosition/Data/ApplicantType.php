<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

enum ApplicantType: string
{
    case People = 'People';

    case Business = 'Business';
}
