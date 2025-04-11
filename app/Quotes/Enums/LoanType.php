<?php

declare(strict_types=1);

namespace App\Quotes\Enums;

enum LoanType: string
{
    case Consumer = 'Consumer';

    case Commercial = 'Commercial';
}
