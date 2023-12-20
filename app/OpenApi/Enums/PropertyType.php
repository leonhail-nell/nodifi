<?php

declare(strict_types=1);

namespace App\OpenApi\Enums;

enum PropertyType: string
{
    case Query = 'query';

    case Header = 'header';

    case Cookie = 'cookie';

    case Url = 'url';

    case Body = 'body';
}
