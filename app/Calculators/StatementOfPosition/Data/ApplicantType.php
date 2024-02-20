<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition\Data;

enum ApplicantType: string
{
    case People = 'People';

    case Business = 'Business';
}
