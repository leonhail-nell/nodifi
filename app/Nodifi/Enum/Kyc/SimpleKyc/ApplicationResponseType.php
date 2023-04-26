<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Kyc\SimpleKyc;

enum ApplicationResponseType: string
{
    case Simple = 's';

    case Verbose = 'v';
}
