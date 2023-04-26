<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Kyc\SimpleKyc;

enum ReportType: string
{
    case Base64 = 'base64';

    case Url = 'url';
}
